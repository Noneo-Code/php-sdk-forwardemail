<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `CalendarEvent` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class CalendarEventDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $id = null,
        public ?string $calendarId = null,
        public ?string $ical = null,
        public ?string $summary = null,
        public ?string $description = null,
        public ?string $location = null,
        public ?\DateTimeImmutable $startDate = null,
        public ?\DateTimeImmutable $endDate = null,
        public ?string $uid = null,
        public ?string $status = null,
        public ?string $organizer = null,
        public ?\DateTimeImmutable $deletedAt = null,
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
            calendarId: Cast::string($data['calendar_id'] ?? null),
            ical: Cast::string($data['ical'] ?? null),
            summary: Cast::string($data['summary'] ?? null),
            description: Cast::string($data['description'] ?? null),
            location: Cast::string($data['location'] ?? null),
            startDate: Cast::dateTime($data['start_date'] ?? null),
            endDate: Cast::dateTime($data['end_date'] ?? null),
            uid: Cast::string($data['uid'] ?? null),
            status: Cast::string($data['status'] ?? null),
            organizer: Cast::string($data['organizer'] ?? null),
            deletedAt: Cast::dateTime($data['deleted_at'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            object: Cast::string($data['object'] ?? null),
            raw: $data,
        );
    }
}
