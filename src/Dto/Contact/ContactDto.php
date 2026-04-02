<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Contact;

class ContactDto
{
    public function __construct(
        public string $id,
        public ?string $uid = null,
        public ?string $full_name = null,
        public ?string $content = null,
        public ?string $etag = null,
        public ?bool $is_group = null,
        public ?array $emails = null,
        public ?array $phone_numbers = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $object = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            uid: isset($data['uid']) ? $data['uid'] : null,
            full_name: isset($data['full_name']) ? $data['full_name'] : null,
            content: isset($data['content']) ? $data['content'] : null,
            etag: isset($data['etag']) ? $data['etag'] : null,
            is_group: isset($data['is_group']) ? $data['is_group'] : null,
            emails: isset($data['emails']) ? $data['emails'] : null,
            phone_numbers: isset($data['phone_numbers']) ? $data['phone_numbers'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            object: isset($data['object']) ? $data['object'] : null,
        );
    }
}
