<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Folder` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class FolderDto
{
    /**
     * @param list<string>|null       $flags
     * @param array<array-key, mixed> $raw   corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $id = null,
        public ?string $path = null,
        public ?string $name = null,
        public ?string $parent = null,
        public ?int $uidValidity = null,
        public ?int $uidNext = null,
        public ?int $modifyIndex = null,
        public ?bool $subscribed = null,
        public ?array $flags = null,
        public ?int $retention = null,
        public ?string $specialUse = null,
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
            path: Cast::string($data['path'] ?? null),
            name: Cast::string($data['name'] ?? null),
            parent: Cast::string($data['parent'] ?? null),
            uidValidity: Cast::int($data['uid_validity'] ?? null),
            uidNext: Cast::int($data['uid_next'] ?? null),
            modifyIndex: Cast::int($data['modify_index'] ?? null),
            subscribed: Cast::bool($data['subscribed'] ?? null),
            flags: Cast::strings($data['flags'] ?? null),
            retention: Cast::int($data['retention'] ?? null),
            specialUse: Cast::string($data['special_use'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            object: Cast::string($data['object'] ?? null),
            raw: $data,
        );
    }
}
