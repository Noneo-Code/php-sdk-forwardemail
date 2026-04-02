<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Email;

class EmailDto
{
    public function __construct(
        public string $id,
        public ?string $object = null,
        public ?string $status = null,
        public ?string $domain = null,
        public ?string $subject = null,
        public ?string $messageId = null,
        public ?string $date = null,
        public ?array $accepted = null,
        public ?array $hard_bounces = null,
        public ?array $soft_bounces = null,
        public ?bool $is_bounce = null,
        public ?bool $is_redacted = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $link = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            object: isset($data['object']) ? $data['object'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            domain: isset($data['domain']) ? $data['domain'] : null,
            subject: isset($data['subject']) ? $data['subject'] : null,
            messageId: isset($data['messageId']) ? $data['messageId'] : null,
            date: isset($data['date']) ? $data['date'] : null,
            accepted: isset($data['accepted']) ? $data['accepted'] : null,
            hard_bounces: isset($data['hard_bounces']) ? $data['hard_bounces'] : null,
            soft_bounces: isset($data['soft_bounces']) ? $data['soft_bounces'] : null,
            is_bounce: isset($data['is_bounce']) ? $data['is_bounce'] : null,
            is_redacted: isset($data['is_redacted']) ? $data['is_redacted'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            link: isset($data['link']) ? $data['link'] : null,
        );
    }
}
