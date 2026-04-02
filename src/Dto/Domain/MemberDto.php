<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Domain;

class MemberDto
{
    public function __construct(
        public string $id,
        public string $email,
        public string $role,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            email: $data['email'],
            role: $data['role'],
        );
    }
}
