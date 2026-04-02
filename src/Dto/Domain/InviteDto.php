<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Domain;

class InviteDto
{
    public function __construct(
        public string $email,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'],
        );
    }
}
