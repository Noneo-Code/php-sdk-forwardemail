<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\SieveScript;

class SieveScriptDto
{
    public function __construct(
        public string $id,
        public ?string $name = null,
        public ?string $content = null,
        public ?string $alias = null,
        public ?bool $is_active = null,
        public ?int $priority = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $object = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: isset($data['name']) ? $data['name'] : null,
            content: isset($data['content']) ? $data['content'] : null,
            alias: isset($data['alias']) ? $data['alias'] : null,
            is_active: isset($data['is_active']) ? $data['is_active'] : null,
            priority: isset($data['priority']) ? $data['priority'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            object: isset($data['object']) ? $data['object'] : null,
        );
    }
}
