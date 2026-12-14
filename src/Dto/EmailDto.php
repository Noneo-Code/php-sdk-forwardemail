<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Email` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class EmailDto
{
    /**
     * @param list<string>|null       $hardBounces
     * @param list<string>|null       $softBounces
     * @param list<string>|null       $accepted
     * @param array<array-key, mixed> $raw         corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?bool $isRedacted = null,
        public ?array $hardBounces = null,
        public ?array $softBounces = null,
        public ?bool $isBounce = null,
        public ?bool $isDsn = null,
        public ?string $alias = null,
        public ?string $domain = null,
        public ?string $user = null,
        public ?string $status = null,
        public ?bool $isLocked = null,
        public ?EmailEnvelopeDto $envelope = null,
        public ?string $messageId = null,
        public ?\DateTimeImmutable $date = null,
        public ?string $subject = null,
        public ?array $accepted = null,
        public ?string $id = null,
        public ?string $object = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null,
        public ?string $link = null,
        public ?bool $requireTLS = null,
        public ?int $size = null,
        public ?string $remoteAddress = null,
        public ?int $deliveryTime = null,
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
            isRedacted: Cast::bool($data['is_redacted'] ?? null),
            hardBounces: Cast::strings($data['hard_bounces'] ?? null),
            softBounces: Cast::strings($data['soft_bounces'] ?? null),
            isBounce: Cast::bool($data['is_bounce'] ?? null),
            isDsn: Cast::bool($data['is_dsn'] ?? null),
            alias: Cast::string($data['alias'] ?? null),
            domain: Cast::string($data['domain'] ?? null),
            user: Cast::string($data['user'] ?? null),
            status: Cast::string($data['status'] ?? null),
            isLocked: Cast::bool($data['is_locked'] ?? null),
            envelope: Cast::object($data['envelope'] ?? null, EmailEnvelopeDto::fromArray(...)),
            messageId: Cast::string($data['messageId'] ?? null),
            date: Cast::dateTime($data['date'] ?? null),
            subject: Cast::string($data['subject'] ?? null),
            accepted: Cast::strings($data['accepted'] ?? null),
            id: Cast::string($data['id'] ?? null),
            object: Cast::string($data['object'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            link: Cast::string($data['link'] ?? null),
            requireTLS: Cast::bool($data['requireTLS'] ?? null),
            size: Cast::int($data['size'] ?? null),
            remoteAddress: Cast::string($data['remote_address'] ?? null),
            deliveryTime: Cast::int($data['delivery_time'] ?? null),
            raw: $data,
        );
    }
}
