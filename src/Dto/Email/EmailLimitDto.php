<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Email;

class EmailLimitDto
{
    public function __construct(
        public int $count,
        public int $limit,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            count: $data['count'],
            limit: $data['limit'],
        );
    }
}
