<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `PushToken` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class PushTokenDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $id = null,
        public ?string $alias = null,
        public ?string $platform = null,
        #[\SensitiveParameter] public ?string $token = null,
        public ?string $deviceName = null,
        public ?\DateTimeImmutable $lastUsedAt = null,
        public ?int $failureCount = null,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null,
        public ?string $object = null,
        public array $raw = [],
    ) {
    }

    /**
     * Toute valeur absente ou d'un type inattendu devient `null` ; elle reste
     * lisible dans `raw`.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Cast::string($data['id'] ?? null),
            alias: Cast::string($data['alias'] ?? null),
            platform: Cast::string($data['platform'] ?? null),
            token: Cast::string($data['token'] ?? null),
            deviceName: Cast::string($data['device_name'] ?? null),
            lastUsedAt: Cast::dateTime($data['last_used_at'] ?? null),
            failureCount: Cast::int($data['failure_count'] ?? null),
            expiresAt: Cast::dateTime($data['expires_at'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            object: Cast::string($data['object'] ?? null),
            raw: $data,
        );
    }
}
