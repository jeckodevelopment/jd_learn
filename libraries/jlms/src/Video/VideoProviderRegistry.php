<?php

declare(strict_types=1);

namespace Jlms\Contracts\Video;

final class VideoProviderRegistry implements VideoProviderRegistryInterface
{
    private array $descriptors = [];
    private array $factories = [];
    private array $instances = [];
    /** @var array<string, string> Fixed reason codes; never stores arbitrary plugin error text. */
    private array $registrationErrors = [];

    public function __construct(private readonly bool $isolateRegistrationErrors = false)
    {
    }

    private function rejectRegistration(string $key, string $reason): void
    {
        if (!$this->isolateRegistrationErrors) {
            throw new \DomainException($reason);
        }

        // Do not surface malformed keys. A valid but conflicting key becomes
        // unavailable regardless of registration order, not a fallback adapter.
        $this->registrationErrors[$key] ??= $reason;
        unset($this->descriptors[$key], $this->factories[$key], $this->instances[$key]);
    }

    /** @return array<string, string> The empty key represents invalid provider identifiers. */
    public function registrationErrors(): array
    {
        return $this->registrationErrors;
    }

    public function register(ProviderDescriptor $descriptor, \Closure $factory): void
    {
        $validKey = preg_match('/^[a-z][a-z0-9_]{1,63}$/D', $descriptor->key) === 1;
        if (!$validKey || $descriptor->contractMajor !== 1) {
            $this->rejectRegistration($validKey ? $descriptor->key : '', 'PROVIDER_CONTRACT_MISMATCH');

            return;
        }
        if (isset($this->registrationErrors[$descriptor->key])) {
            return;
        }
        if (isset($this->descriptors[$descriptor->key])) {
            $this->rejectRegistration($descriptor->key, 'DUPLICATE_PROVIDER_KEY');

            return;
        }
        $this->descriptors[$descriptor->key] = $descriptor;
        $this->factories[$descriptor->key] = $factory;
    }

    public function get(string $providerKey): VideoProviderInterface
    {
        if (isset($this->registrationErrors[$providerKey])) {
            throw new \DomainException($this->registrationErrors[$providerKey]);
        }
        if (!isset($this->factories[$providerKey])) {
            throw new \DomainException('PROVIDER_UNAVAILABLE');
        }

        if (!isset($this->instances[$providerKey])) {
            $adapter = ($this->factories[$providerKey])();
            if (
                !$adapter instanceof VideoProviderInterface
                || $adapter->getDescriptor()->key !== $providerKey
                || $adapter->getDescriptor()->contractMajor !== $this->descriptors[$providerKey]->contractMajor
            ) {
                throw new \DomainException('PROVIDER_CONTRACT_MISMATCH');
            }
            $this->instances[$providerKey] = $adapter;
        }

        return $this->instances[$providerKey];
    }

    public function descriptors(): array
    {
        return array_values($this->descriptors);
    }
}
