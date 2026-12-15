<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Alias` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class AliasDto
{
    /**
     * @param list<string>|null       $labels
     * @param list<string>|null       $verifiedRecipients
     * @param list<string>|null       $pendingRecipients
     * @param list<string>|null       $recipients
     * @param array<array-key, mixed> $raw                corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?AliasUserDto $user = null,
        public ?AliasDomainDto $domain = null,
        public ?string $name = null,
        public ?array $labels = null,
        public ?bool $isEnabled = null,
        public ?bool $hasRecipientVerification = null,
        public ?array $verifiedRecipients = null,
        public ?array $pendingRecipients = null,
        public ?array $recipients = null,
        public ?string $id = null,
        public ?string $object = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null,
        public ?string $storageLocation = null,
        public ?bool $hasImap = null,
        public ?int $retention = null,
        public ?int $smtpLimit = null,
        public ?bool $isSmtpSuspended = null,
        public ?\DateTimeImmutable $smtpSuspendedSentAt = null,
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
            user: Cast::object($data['user'] ?? null, AliasUserDto::fromArray(...)),
            domain: Cast::object($data['domain'] ?? null, AliasDomainDto::fromArray(...)),
            name: Cast::string($data['name'] ?? null),
            labels: Cast::strings($data['labels'] ?? null),
            isEnabled: Cast::bool($data['is_enabled'] ?? null),
            hasRecipientVerification: Cast::bool($data['has_recipient_verification'] ?? null),
            verifiedRecipients: Cast::strings($data['verified_recipients'] ?? null),
            pendingRecipients: Cast::strings($data['pending_recipients'] ?? null),
            recipients: Cast::strings($data['recipients'] ?? null),
            id: Cast::string($data['id'] ?? null),
            object: Cast::string($data['object'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            storageLocation: Cast::string($data['storage_location'] ?? null),
            hasImap: Cast::bool($data['has_imap'] ?? null),
            retention: Cast::int($data['retention'] ?? null),
            smtpLimit: Cast::int($data['smtp_limit'] ?? null),
            isSmtpSuspended: Cast::bool($data['is_smtp_suspended'] ?? null),
            smtpSuspendedSentAt: Cast::dateTime($data['smtp_suspended_sent_at'] ?? null),
            raw: $data,
        );
    }
}
