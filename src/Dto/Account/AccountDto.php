<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Account;

class AccountDto
{
    public function __construct(
        public string $id,
        public ?string $email = null,
        public ?string $plan = null,
        public ?string $display_name = null,
        public ?bool $otp_enabled = null,
        public ?int $max_quota_per_alias = null,
        public ?string $api_token = null,
        public ?string $locale = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            email: isset($data['email']) ? $data['email'] : null,
            plan: isset($data['plan']) ? $data['plan'] : null,
            display_name: isset($data['display_name']) ? $data['display_name'] : null,
            otp_enabled: isset($data['otp_enabled']) ? $data['otp_enabled'] : null,
            max_quota_per_alias: isset($data['max_quota_per_alias']) ? $data['max_quota_per_alias'] : null,
            api_token: isset($data['api_token']) ? $data['api_token'] : null,
            locale: isset($data['locale']) ? $data['locale'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
        );
    }
}
