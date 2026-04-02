<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Calendar;

class CalendarDto
{
    public function __construct(
        public string $id,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $color = null,
        public ?string $timezone = null,
        public ?int $order = null,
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
            description: isset($data['description']) ? $data['description'] : null,
            color: isset($data['color']) ? $data['color'] : null,
            timezone: isset($data['timezone']) ? $data['timezone'] : null,
            order: isset($data['order']) ? $data['order'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            object: isset($data['object']) ? $data['object'] : null,
        );
    }
}
