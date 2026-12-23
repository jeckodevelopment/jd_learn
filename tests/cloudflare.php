<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/cloudflare.functions.php';


require __DIR__ . '/bootstrap.php';
require __DIR__ . '/cloudflare-fixture.php';
use Jlms\Plugin\Jlmsvideo\Cloudflarestream\Provider\Provider;
use Jlms\Contracts\Video\VideoSource;
use Jlms\Contracts\Video\PlaybackContext;
use Jlms\Contracts\Video\MetadataContext;

$checks = 0;

$streamPlugin = file_get_contents(
    dirname(__DIR__) . '/plugins/jlmsvideo/cloudflarestream/src/Extension/Cloudflarestream.php'
);
cfExpect(
    is_string($streamPlugin) && str_contains(
        preg_replace('/\\s+/', '', $streamPlugin) ?? '',
        "getHttp(['follow_location'=>false,'timeout'=>\$timeout],['Curl','Stream'])"
    ),
    'Stream HttpFactory selects drivers compatible with its transport options'
);


[$config, $secret, $transport, $state] = cloudflareFixture();
$p = new Provider($config, $secret, $transport);
$source = new VideoSource('cloudflarestream', str_repeat('b', 32), 1);
$now = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
$context = new PlaybackContext(1, 2, 3, 'it-IT', 0, 'grant', $now);
$metadataContext = new MetadataContext(1, 'it-IT', true);
cfExpect(!(new Provider())->getDescriptor()->configured, 'provider closed by default');
cfExpect($p->getDescriptor()->configured && count($state->calls) === 0, 'configuration check performs no HTTP');
cfExpect(
    !str_contains(json_encode($p->getDescriptor(), JSON_THROW_ON_ERROR), $state->secretValue),
    'provider descriptor never includes the resolved API secret'
);
cfExpect((new Provider(
    array_replace($config, ['signing_mode' => 'local_key']),
    $secret,
    $transport
))->getDescriptor()->configured, 'legacy local signing mode is ignored');
foreach (
    ['account_id' => 'evil/../account','playback_domain' => 'attacker.example','site_host'
    => 'https://school.example','token_ttl_seconds' => 10] as $field => $value
) {
    cfExpect(
        !(new Provider(array_replace($config, [$field => $value]), $secret, $transport))->getDescriptor()->configured,
        'bad config closed: ' . $field
    );
}
foreach (
    ['-bad.example', 'bad-.example', 'good.-bad.example', 'good.bad-.example', 'good..example',
        str_repeat('a', 64) . '.example', 'school.example.', 'school.example:443', ['school.example']] as $host
) {
    $invalidProvider = new Provider(array_replace($config, ['site_host' => $host]), $secret, $transport);
    cfExpect(!$invalidProvider->getDescriptor()->configured, 'EDGE-12: malformed local hostname fails closed');
    cfDenied(fn() => $invalidProvider->createPlaybackDescriptor($source, $context), 'COM_JLMS_VIDEO_CONFIGURATION');
}
$secrets = new \Jlms\Contracts\Security\EnvironmentSecretProvider();
cfDenied(fn()=>$secrets->resolve('raw-api-secret'), 'COM_JLMS_VIDEO_CONFIGURATION');
cfDenied(fn()=>$secrets->resolve('env:PATH'), 'COM_JLMS_VIDEO_CONFIGURATION');
cfDenied(fn()=>$secrets->resolve('env:JLMS_SECRET_ABSENT_FIXTURE'), 'COM_JLMS_VIDEO_CONFIGURATION');
putenv('JLMS_SECRET_CI_FIXTURE=ci-disposable-value');
cfExpect($secrets->resolve('env:JLMS_SECRET_CI_FIXTURE') === 'ci-disposable-value', 'environment reference resolved');
$legacySecrets = new \Jlms\Component\Jlms\Administrator\Infrastructure\EnvironmentSecretProvider();
cfExpect($legacySecrets->get('ENV:JLMS_SECRET_CI_FIXTURE') === 'ci-disposable-value', 'legacy adapter scoped');
putenv('JLMS_SECRET_CI_FIXTURE=ci-rotated-value');
cfExpect($secrets->resolve('env:JLMS_SECRET_CI_FIXTURE') === 'ci-rotated-value', 'same resolver sees rotation');
cfExpect($legacySecrets->get('ENV:JLMS_SECRET_CI_FIXTURE') === 'ci-rotated-value', 'legacy adapter sees rotation');
putenv('JLMS_SECRET_CI_FIXTURE');
foreach (['env:PATH', 'env:JLMS_SECRET_', 'raw-fixture-value', "env:JLMS_SECRET_CI_FIXTURE\n", ['env:PATH']] as $bad) {
    try {
        $secrets::filterReference($bad);
        throw new \LogicException('Invalid secret reference accepted');
    } catch (\RuntimeException $error) {
        cfExpect($error->getMessage() === 'COM_JLMS_VIDEO_CONFIGURATION', 'invalid reference sanitized');
    }
}
cfExpect($secrets::filterReference('') === '', 'blank reference disables configuration');
cfExpect(
    $secrets::filterReference('env:JLMS_SECRET_CI_FIXTURE') === 'env:JLMS_SECRET_CI_FIXTURE',
    'configuration stores reference only'
);
cfDenied(fn() => $legacySecrets->get('ENV:PATH'), 'COM_JLMS_VIDEO_CONFIGURATION');
cfDenied(fn() => $secrets->resolve('env:JLMS_SECRET_CI_FIXTURE'), 'COM_JLMS_VIDEO_CONFIGURATION');
// SECDEV-05: author-facing URL normalization is not a transport authorization boundary.
foreach (
    [
        ' ' . $source->reference,
        'https://videodelivery.net/' . $source->reference . '/iframe',
        $source->reference . '/token',
        $source->reference . '?x=1',
        strtoupper($source->reference),
    ] as $reference
) {
    $unsafe = new VideoSource('cloudflarestream', $reference, 1);
    $before = count($state->calls);
    $secretReads = $state->secretReads;
    cfDenied(fn() => $p->fetchMetadata($unsafe, $metadataContext), 'COM_JLMS_SOURCE_INVALID');
    cfExpect(count($state->calls) === $before, 'Noncanonical reference must not reach transport');
    cfExpect($state->secretReads === $secretReads, 'Noncanonical reference must not resolve credentials');
}
$state->protected = false;
cfDenied(fn()=>$p->createPlaybackDescriptor($source, $context), 'COM_JLMS_VIDEO_REMOTE_UNPROTECTED');
cfExpect(
    !in_array('POST', array_column($state->calls, 'method'), true),
    'unprotected video never receives a signing request'
);
$state->protected = true;
$state->ready = false;
cfDenied(fn()=>$p->fetchMetadata($source, $metadataContext), 'COM_JLMS_VIDEO_REMOTE_NOT_READY');
$state->ready = true;
foreach (
    [
        [], ['*'], ['other.example'], ['*.school.example'],
        ['school.example', '*'], ['school.example', '*.school.example'],
        ['school.example', 'school.*'], ['school.example', 42],
        ['school.example', ['nested.example']], ['school.example', ''],
        ['host' => 'school.example'],
        ['school.example', 'https://other.example'], ['school.example', 'other.example:443'],
        ['school.example', 'good.-bad.example'], ['school.example', 'good.bad-.example'],
        ['school.example', 'other..example'], ['school.example', str_repeat('a', 64) . '.example'],
        ['school.example', 'other.example.'], ['school.example', 'other.example/path'],
    ] as $origins
) {
    $state->origins = $origins;
    $before = count($state->calls);
    cfDenied(fn() => $p->createPlaybackDescriptor($source, $context), 'COM_JLMS_VIDEO_ORIGIN_REJECTED');
    cfExpect(
        array_column(array_slice($state->calls, $before), 'method') === ['GET'],
        'unsafe origins stop before signing'
    );
}
$state->origins = ['school.example', 'second.example'];
$p->fetchMetadata($source, $metadataContext);
cfExpect(end($state->calls)['method'] === 'GET', 'exact additional host accepted');
$state->origins = ['school.example'];
foreach (
    [
        'https://other.example/' . $source->reference . '/manifest/video.m3u8',
        'http://customer-ci.cloudflarestream.com/' . $source->reference . '/manifest/video.m3u8',
        'https://customer-ci.cloudflarestream.com:8443/' . $source->reference . '/manifest/video.m3u8',
        'https://user@customer-ci.cloudflarestream.com/' . $source->reference . '/manifest/video.m3u8',
        'https://customer-ci.cloudflarestream.com/' . str_repeat('c', 32) . '/manifest/video.m3u8',
        'https://customer-ci.cloudflarestream.com/' . $source->reference . '/manifest/video.m3u8?unexpected=1',
        'https://customer-ci.cloudflarestream.com/' . $source->reference . '/manifest/video.m3u8#unexpected',
        ['malformed'],
    ] as $hls
) {
    $state->hls = $hls;
    $before = count($state->calls);
    cfDenied(fn() => $p->createPlaybackDescriptor($source, $context), 'COM_JLMS_VIDEO_CONFIGURATION');
    cfExpect(
        array_column(array_slice($state->calls, $before), 'method') === ['GET'],
        'invalid playback domain or metadata stop before signing'
    );
}
$state->hls = null;
foreach (
    [401 => 'COM_JLMS_VIDEO_CREDENTIAL_REJECTED',404 => 'COM_JLMS_VIDEO_REMOTE_NOT_FOUND',429
    => 'COM_JLMS_VIDEO_PROVIDER_BUSY',302 => 'COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE',500
    => 'COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE'] as $status => $key
) {
    $state->status = $status;
    cfDenied(fn()=>$p->fetchMetadata($source, $metadataContext), $key);
}
$state->status = 200;
// ACL-DET-02: resolve the current environment value per request and redact transport failures.
$secretReadsBeforeRequest = $state->secretReads;
$state->secretValue = 'ci-rotated-secret-marker';
$p->fetchMetadata($source, $metadataContext);
cfExpect($state->secretReads > $secretReadsBeforeRequest, 'provider resolves the current secret for each request');
cfExpect(
    end($state->calls)['headers']['Authorization'] === 'Bearer ci-rotated-secret-marker',
    'provider uses the newly resolved secret after rotation'
);
cfExpect(
    !str_contains(json_encode($p->getDescriptor(), JSON_THROW_ON_ERROR), $state->secretValue),
    'rotated API secret is absent from provider status'
);
$state->transportFailure = 'ci-transport-secret-leak-marker';
$failureProvider = new Provider(
    $config,
    $secret,
    static function () use ($state): array {
        throw new RuntimeException($state->transportFailure);
    }
);
try {
    $failureProvider->fetchMetadata($source, $metadataContext);
    throw new RuntimeException('Expected provider transport failure');
} catch (RuntimeException $error) {
    cfExpect(
        $error->getMessage() === 'COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE'
        && !str_contains($error->getMessage(), $state->transportFailure)
        && !str_contains($error->getMessage(), $state->secretValue),
        'provider errors redact transport details and resolved credentials'
    );
}
$state->secretValue = 'ci-disposable-not-a-real-secret';
$grant = $p->createPlaybackDescriptor($source, $context);
cfExpect($grant->expiresAt->getTimestamp() === $now->getTimestamp() + 60 && $grant
    ->playerOptions['renew_after_seconds'] === 40, 'bounded lifetime and early renewal');
cfExpect(
    !str_contains(json_encode($grant, JSON_THROW_ON_ERROR), 'ci-disposable-not-a-real-secret'),
    'server secret absent from browser descriptor'
);
$request = end($state->calls);
cfExpect($request['url'] === 'https://api.cloudflare.com/client/v4/accounts/' . str_repeat(
    'a',
    32
) . '/stream/' . str_repeat(
    'b',
    32
) . '/token', 'fixed API account/video path');
cfExpect(json_decode($request['body'], true)['downloadable'] === false, 'downloads disabled');
$state->tokenMode = 'expiry-decimal';
$decimalGrant = $p->createPlaybackDescriptor($source, $context);
cfExpect(
    $decimalGrant->expiresAt == $grant->expiresAt
        && $decimalGrant->playerOptions['renew_after_seconds'] === $grant->playerOptions['renew_after_seconds'],
    'decimal epoch from the provider preserves the exact expiry and renewal limits'
);
foreach (
    ['none', 'foreign', 'long', 'download', 'null-download', 'expiry-decimal-late', 'expiry-overflow',
        'expiry-noncanonical'] as $mode
) {
    $state->tokenMode = $mode;
    cfDenied(fn()=>$p->createPlaybackDescriptor($source, $context), 'COM_JLMS_VIDEO_PROVIDER_UNAVAILABLE');
}
$state->tokenMode = 'valid';
$grantOptions = $grant->playerOptions;
cfExpect(
    array_diff(array_keys($grantOptions), ['domain', 'token', 'autoplay', 'renew_after_seconds']) === [],
    'EDGE-12: Stream descriptor exposes no poster, download link or public reference'
);
$deadline = $now->modify('+25 seconds');
$grant = $p->createPlaybackDescriptor($source, new PlaybackContext(1, 2, 3, 'it-IT', 0, 'grant', $now, $deadline));
cfExpect($grant->expiresAt->getTimestamp() === $deadline->getTimestamp(), 'access window clamps token expiry');
echo json_encode(
    ['cloudflare_checks' => $checks,'status' => 'passed','transport' => 'injected fixture; no live provider request'],
    JSON_THROW_ON_ERROR
) . PHP_EOL;
