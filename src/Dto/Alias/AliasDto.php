<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Alias;

class AliasDto
{
    public function __construct(
        public string $id,
        public ?string $name = null,
        public ?array $domain = null,
        public ?array $user = null,
        public ?array $labels = null,
        public ?bool $is_enabled = null,
        public ?bool $has_recipient_verification = null,
        public ?array $verified_recipients = null,
        public ?array $pending_recipients = null,
        public ?array $recipients = null,
        public ?string $object = null,
        public ?string $storage_location = null,
        public ?bool $has_imap = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: isset($data['name']) ? $data['name'] : null,
            domain: isset($data['domain']) ? $data['domain'] : null,
            user: isset($data['user']) ? $data['user'] : null,
            labels: isset($data['labels']) ? $data['labels'] : null,
            is_enabled: isset($data['is_enabled']) ? $data['is_enabled'] : null,
            has_recipient_verification: isset($data['has_recipient_verification']) ? $data['has_recipient_verification'] : null,
            verified_recipients: isset($data['verified_recipients']) ? $data['verified_recipients'] : null,
            pending_recipients: isset($data['pending_recipients']) ? $data['pending_recipients'] : null,
            recipients: isset($data['recipients']) ? $data['recipients'] : null,
            object: isset($data['object']) ? $data['object'] : null,
            storage_location: isset($data['storage_location']) ? $data['storage_location'] : null,
            has_imap: isset($data['has_imap']) ? $data['has_imap'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
        );
    }
}
