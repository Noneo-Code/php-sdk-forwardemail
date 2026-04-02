<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Folder;

class FolderDto
{
    public function __construct(
        public string $id,
        public ?string $path = null,
        public ?string $name = null,
        public ?string $parent = null,
        public ?int $uid_validity = null,
        public ?int $uid_next = null,
        public ?int $modify_index = null,
        public ?bool $subscribed = null,
        public ?array $flags = null,
        public ?int $retention = null,
        public ?string $special_use = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $object = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            path: isset($data['path']) ? $data['path'] : null,
            name: isset($data['name']) ? $data['name'] : null,
            parent: isset($data['parent']) ? $data['parent'] : null,
            uid_validity: isset($data['uid_validity']) ? $data['uid_validity'] : null,
            uid_next: isset($data['uid_next']) ? $data['uid_next'] : null,
            modify_index: isset($data['modify_index']) ? $data['modify_index'] : null,
            subscribed: isset($data['subscribed']) ? $data['subscribed'] : null,
            flags: isset($data['flags']) ? $data['flags'] : null,
            retention: isset($data['retention']) ? $data['retention'] : null,
            special_use: isset($data['special_use']) ? $data['special_use'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            object: isset($data['object']) ? $data['object'] : null,
        );
    }
}
