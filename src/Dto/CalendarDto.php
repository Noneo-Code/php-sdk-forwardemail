<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Calendar` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class CalendarDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $id = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $color = null,
        public ?string $timezone = null,
        public ?int $order = null,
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
            name: Cast::string($data['name'] ?? null),
            description: Cast::string($data['description'] ?? null),
            color: Cast::string($data['color'] ?? null),
            timezone: Cast::string($data['timezone'] ?? null),
            order: Cast::int($data['order'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            object: Cast::string($data['object'] ?? null),
            raw: $data,
        );
    }
}
