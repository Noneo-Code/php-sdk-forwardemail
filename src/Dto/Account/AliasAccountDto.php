<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Account;

class AliasAccountDto
{
    public function __construct(
        public string $id,
        public ?string $name = null,
        public ?string $email = null,
        public ?string $domain_id = null,
        public ?string $domain_name = null,
        public ?int $storage_used = null,
        public ?int $storage_quota = null,
        public ?bool $has_imap = null,
        public ?bool $has_pgp = null,
        public ?string $public_key = null,
        public ?string $locale = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: isset($data['name']) ? $data['name'] : null,
            email: isset($data['email']) ? $data['email'] : null,
            domain_id: isset($data['domain_id']) ? $data['domain_id'] : null,
            domain_name: isset($data['domain_name']) ? $data['domain_name'] : null,
            storage_used: isset($data['storage_used']) ? $data['storage_used'] : null,
            storage_quota: isset($data['storage_quota']) ? $data['storage_quota'] : null,
            has_imap: isset($data['has_imap']) ? $data['has_imap'] : null,
            has_pgp: isset($data['has_pgp']) ? $data['has_pgp'] : null,
            public_key: isset($data['public_key']) ? $data['public_key'] : null,
            locale: isset($data['locale']) ? $data['locale'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
        );
    }
}
