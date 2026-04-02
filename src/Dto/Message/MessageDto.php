<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Message;

class MessageDto
{
    public function __construct(
        public string $id,
        public ?string $root_id = null,
        public ?string $folder_id = null,
        public ?string $folder_path = null,
        public ?string $thread_id = null,
        public ?string $header_message_id = null,
        public ?bool $is_unread = null,
        public ?bool $is_flagged = null,
        public ?bool $is_deleted = null,
        public ?bool $is_draft = null,
        public ?bool $is_junk = null,
        public ?bool $is_copied = null,
        public ?bool $is_encrypted = null,
        public ?bool $is_searchable = null,
        public ?bool $is_expired = null,
        public ?bool $has_attachment = null,
        public ?string $retention_date = null,
        public ?string $internal_date = null,
        public ?string $header_date = null,
        public ?string $subject = null,
        public ?array $flags = null,
        public ?array $labels = null,
        public ?int $size = null,
        public ?int $uid = null,
        public ?int $modseq = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $object = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            root_id: isset($data['root_id']) ? $data['root_id'] : null,
            folder_id: isset($data['folder_id']) ? $data['folder_id'] : null,
            folder_path: isset($data['folder_path']) ? $data['folder_path'] : null,
            thread_id: isset($data['thread_id']) ? $data['thread_id'] : null,
            header_message_id: isset($data['header_message_id']) ? $data['header_message_id'] : null,
            is_unread: isset($data['is_unread']) ? $data['is_unread'] : null,
            is_flagged: isset($data['is_flagged']) ? $data['is_flagged'] : null,
            is_deleted: isset($data['is_deleted']) ? $data['is_deleted'] : null,
            is_draft: isset($data['is_draft']) ? $data['is_draft'] : null,
            is_junk: isset($data['is_junk']) ? $data['is_junk'] : null,
            is_copied: isset($data['is_copied']) ? $data['is_copied'] : null,
            is_encrypted: isset($data['is_encrypted']) ? $data['is_encrypted'] : null,
            is_searchable: isset($data['is_searchable']) ? $data['is_searchable'] : null,
            is_expired: isset($data['is_expired']) ? $data['is_expired'] : null,
            has_attachment: isset($data['has_attachment']) ? $data['has_attachment'] : null,
            retention_date: isset($data['retention_date']) ? $data['retention_date'] : null,
            internal_date: isset($data['internal_date']) ? $data['internal_date'] : null,
            header_date: isset($data['header_date']) ? $data['header_date'] : null,
            subject: isset($data['subject']) ? $data['subject'] : null,
            flags: isset($data['flags']) ? $data['flags'] : null,
            labels: isset($data['labels']) ? $data['labels'] : null,
            size: isset($data['size']) ? $data['size'] : null,
            uid: isset($data['uid']) ? $data['uid'] : null,
            modseq: isset($data['modseq']) ? $data['modseq'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            object: isset($data['object']) ? $data['object'] : null,
        );
    }
}
