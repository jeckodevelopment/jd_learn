<?php

declare(strict_types=1);

use Joomla\CMS\Factory;
use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Session\Session;
use Joomla\Session\SessionInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Jlms\Contracts\Event\RegisterVideoProvidersEvent;
use Jlms\Contracts\Video\VideoProviderRegistry;

function videoExpect(bool $value, string $message): void
{
    global $checks;
    if (!$value) {
        throw new \RuntimeException($message);
    }
    $checks++;
}

function videoDenied(callable $work, int $code, string $message): void
{
    try {
        $work();
    } catch (\RuntimeException $error) {
        videoExpect($error->getCode() === $code, $message . ": " . $error->getMessage() . " / " . $error->getCode());
        return;
    }
    throw new \RuntimeException($message);
}

function videoFixtureUpdate(string $table, object $record, bool $nulls = false): void
{
    global $db;
    $db->updateObject("#__" . $table, $record, "id", $nulls);
}

/** Wait for the sibling's normal transaction to reach a named fixture checkpoint. */
function videoWaitForFixtureSignal(string $path): void
{
    $deadline = hrtime(true) + 10_000_000_000;
    while (hrtime(true) < $deadline) {
        clearstatcache(true, $path);
        if (is_file($path)) {
            return;
        }
        usleep(1000);
    }
    throw new \RuntimeException("PRO-06 snapshot fixture checkpoint timed out");
}

/** Start independent Joomla CLI workers and release them at a shared barrier. */
function videoRaceWorkers(string $root, array $payloads): void
{
    $workers = [];
    try {
        foreach ($payloads as $mode => $payload) {
            $pipes = [];
            $process = proc_open(
                [
                    PHP_BINARY,
                    dirname(__DIR__) . '/joomla-video.php',
                    $root,
                    $mode,
                    json_encode($payload, JSON_THROW_ON_ERROR),
                ],
                [
                    0 => ["pipe", "r"],
                    1 => ["pipe", "w"],
                    2 => ["pipe", "w"],
                ],
                $pipes
            );
            if (!is_resource($process)) {
                throw new \RuntimeException("PRO-06 worker could not start");
            }
            $workers[] = [$process, $pipes];
            stream_set_timeout($pipes[1], 30);
            if (trim((string) fgets($pipes[1])) !== "ready") {
                throw new \RuntimeException("PRO-06 worker did not reach barrier");
            }
        }
        foreach ($workers as [$process, $pipes]) {
            fwrite($pipes[0], "go\n");
            fclose($pipes[0]);
        }
        foreach ($workers as [$process, $pipes]) {
            $out = stream_get_contents($pipes[1]);
            $err = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            if (proc_close($process) !== 0 || trim((string) $out) !== "worker passed") {
                throw new \RuntimeException("PRO-06 concurrent completion failed: " . $out . " " . $err);
            }
        }
    } finally {
        foreach ($workers as [$process, $pipes]) {
            foreach ($pipes as $pipe) {
                if (is_resource($pipe)) {
                    fclose($pipe);
                }
            }
            if (is_resource($process)) {
                proc_terminate($process);
                proc_close($process);
            }
        }
    }
}
