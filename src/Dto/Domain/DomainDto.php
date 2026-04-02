<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Domain;

class DomainDto
{
    public function __construct(
        public string $name,
        public string $id,
        public ?string $plan = null,
        public ?bool $has_smtp = null,
        public ?bool $has_mx_record = null,
        public ?bool $has_txt_record = null,
        public ?bool $has_dkim_record = null,
        public ?bool $has_return_path_record = null,
        public ?bool $has_dmarc_record = null,
        public ?bool $has_catchall = null,
        public ?bool $has_regex = null,
        public ?bool $has_recipient_verification = null,
        public ?bool $has_custom_verification = null,
        public ?bool $has_delivery_logs = null,
        public ?bool $has_custom_s3 = null,
        public ?string $s3_endpoint = null,
        public ?string $s3_region = null,
        public ?string $s3_bucket = null,
        public ?bool $require_tls_inbound = null,
        public ?int $retention_days = null,
        public ?string $smtp_port = null,
        public ?int $max_recipients_per_alias = null,
        public ?array $allowlist = null,
        public ?array $denylist = null,
        public ?string $verification_record = null,
        public ?int $storage_used = null,
        public ?int $storage_quota = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $link = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            id: $data['id'],
            plan: isset($data['plan']) ? $data['plan'] : null,
            has_smtp: isset($data['has_smtp']) ? $data['has_smtp'] : null,
            has_mx_record: isset($data['has_mx_record']) ? $data['has_mx_record'] : null,
            has_txt_record: isset($data['has_txt_record']) ? $data['has_txt_record'] : null,
            has_dkim_record: isset($data['has_dkim_record']) ? $data['has_dkim_record'] : null,
            has_return_path_record: isset($data['has_return_path_record']) ? $data['has_return_path_record'] : null,
            has_dmarc_record: isset($data['has_dmarc_record']) ? $data['has_dmarc_record'] : null,
            has_catchall: isset($data['has_catchall']) ? $data['has_catchall'] : null,
            has_regex: isset($data['has_regex']) ? $data['has_regex'] : null,
            has_recipient_verification: isset($data['has_recipient_verification']) ? $data['has_recipient_verification'] : null,
            has_custom_verification: isset($data['has_custom_verification']) ? $data['has_custom_verification'] : null,
            has_delivery_logs: isset($data['has_delivery_logs']) ? $data['has_delivery_logs'] : null,
            has_custom_s3: isset($data['has_custom_s3']) ? $data['has_custom_s3'] : null,
            s3_endpoint: isset($data['s3_endpoint']) ? $data['s3_endpoint'] : null,
            s3_region: isset($data['s3_region']) ? $data['s3_region'] : null,
            s3_bucket: isset($data['s3_bucket']) ? $data['s3_bucket'] : null,
            require_tls_inbound: isset($data['require_tls_inbound']) ? $data['require_tls_inbound'] : null,
            retention_days: isset($data['retention_days']) ? $data['retention_days'] : null,
            smtp_port: isset($data['smtp_port']) ? $data['smtp_port'] : null,
            max_recipients_per_alias: isset($data['max_recipients_per_alias']) ? $data['max_recipients_per_alias'] : null,
            allowlist: isset($data['allowlist']) ? $data['allowlist'] : null,
            denylist: isset($data['denylist']) ? $data['denylist'] : null,
            verification_record: isset($data['verification_record']) ? $data['verification_record'] : null,
            storage_used: isset($data['storage_used']) ? $data['storage_used'] : null,
            storage_quota: isset($data['storage_quota']) ? $data['storage_quota'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            link: isset($data['link']) ? $data['link'] : null,
        );
    }
}
