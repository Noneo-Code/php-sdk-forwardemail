<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Message` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class MessageDto
{
    /**
     * @param list<string>|null            $flags
     * @param list<string>|null            $labels
     * @param array<array-key, mixed>|null $nodemailer
     * @param array<array-key, mixed>      $raw        corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $id = null,
        public ?string $rootId = null,
        public ?string $folderId = null,
        public ?string $folderPath = null,
        public ?string $threadId = null,
        public ?string $headerMessageId = null,
        public ?bool $isUnread = null,
        public ?bool $isFlagged = null,
        public ?bool $isDeleted = null,
        public ?bool $isDraft = null,
        public ?bool $isJunk = null,
        public ?bool $isCopied = null,
        public ?bool $isEncrypted = null,
        public ?bool $isSearchable = null,
        public ?bool $isExpired = null,
        public ?bool $hasAttachment = null,
        public ?\DateTimeImmutable $retentionDate = null,
        public ?\DateTimeImmutable $internalDate = null,
        public ?\DateTimeImmutable $headerDate = null,
        public ?string $subject = null,
        public ?array $flags = null,
        public ?array $labels = null,
        public ?int $size = null,
        public ?int $uid = null,
        public ?int $modseq = null,
        public ?string $transaction = null,
        public ?string $remoteAddress = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null,
        public ?array $nodemailer = null,
        public ?string $rawValue = null,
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
            rootId: Cast::string($data['root_id'] ?? null),
            folderId: Cast::string($data['folder_id'] ?? null),
            folderPath: Cast::string($data['folder_path'] ?? null),
            threadId: Cast::string($data['thread_id'] ?? null),
            headerMessageId: Cast::string($data['header_message_id'] ?? null),
            isUnread: Cast::bool($data['is_unread'] ?? null),
            isFlagged: Cast::bool($data['is_flagged'] ?? null),
            isDeleted: Cast::bool($data['is_deleted'] ?? null),
            isDraft: Cast::bool($data['is_draft'] ?? null),
            isJunk: Cast::bool($data['is_junk'] ?? null),
            isCopied: Cast::bool($data['is_copied'] ?? null),
            isEncrypted: Cast::bool($data['is_encrypted'] ?? null),
            isSearchable: Cast::bool($data['is_searchable'] ?? null),
            isExpired: Cast::bool($data['is_expired'] ?? null),
            hasAttachment: Cast::bool($data['has_attachment'] ?? null),
            retentionDate: Cast::dateTime($data['retention_date'] ?? null),
            internalDate: Cast::dateTime($data['internal_date'] ?? null),
            headerDate: Cast::dateTime($data['header_date'] ?? null),
            subject: Cast::string($data['subject'] ?? null),
            flags: Cast::strings($data['flags'] ?? null),
            labels: Cast::strings($data['labels'] ?? null),
            size: Cast::int($data['size'] ?? null),
            uid: Cast::int($data['uid'] ?? null),
            modseq: Cast::int($data['modseq'] ?? null),
            transaction: Cast::string($data['transaction'] ?? null),
            remoteAddress: Cast::string($data['remote_address'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            nodemailer: Cast::map($data['nodemailer'] ?? null),
            rawValue: Cast::string($data['raw'] ?? null),
            object: Cast::string($data['object'] ?? null),
            raw: $data,
        );
    }
}
