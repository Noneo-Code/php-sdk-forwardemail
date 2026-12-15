<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Contact` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ContactDto
{
    /**
     * @param list<ContactEmailsItemDto>|null       $emails
     * @param list<ContactPhoneNumbersItemDto>|null $phoneNumbers
     * @param array<array-key, mixed>               $raw          corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $id = null,
        public ?string $uid = null,
        public ?string $fullName = null,
        public ?string $content = null,
        public ?string $etag = null,
        public ?bool $isGroup = null,
        public ?array $emails = null,
        public ?array $phoneNumbers = null,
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
            uid: Cast::string($data['uid'] ?? null),
            fullName: Cast::string($data['full_name'] ?? null),
            content: Cast::string($data['content'] ?? null),
            etag: Cast::string($data['etag'] ?? null),
            isGroup: Cast::bool($data['is_group'] ?? null),
            emails: Cast::objects($data['emails'] ?? null, ContactEmailsItemDto::fromArray(...)),
            phoneNumbers: Cast::objects($data['phone_numbers'] ?? null, ContactPhoneNumbersItemDto::fromArray(...)),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            object: Cast::string($data['object'] ?? null),
            raw: $data,
        );
    }
}
