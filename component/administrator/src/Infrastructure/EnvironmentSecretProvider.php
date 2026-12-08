<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Jlms\Contracts\Security\EnvironmentSecretProvider as ServerSecrets;
use Jlms\Contracts\Video\SecretProviderInterface;

/** Compatibility adapter: both contracts share the same restricted server namespace. */
final class EnvironmentSecretProvider implements SecretProviderInterface
{
    public function get(#[\SensitiveParameter] string $reference): string
    {
        if (!str_starts_with($reference, 'ENV:')) {
            throw new \DomainException('INVALID_SECRET_REFERENCE');
        }
        return (new ServerSecrets())->resolve('env:' . substr($reference, 4));
    }
}
