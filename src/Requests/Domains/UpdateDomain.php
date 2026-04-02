<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateDomain extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $domainId,
        private readonly ?string $smtp_port = null,
        private readonly ?bool $has_adult_content_protection = null,
        private readonly ?bool $has_phishing_protection = null,
        private readonly ?bool $has_executable_protection = null,
        private readonly ?bool $has_virus_protection = null,
        private readonly ?bool $has_recipient_verification = null,
        private readonly ?bool $ignore_mx_check = null,
        private readonly ?bool $has_delivery_logs = null,
        private readonly ?int $retention_days = null,
        private readonly ?string $bounce_webhook = null,
        private readonly ?int $max_quota_per_alias = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s', $this->domainId);
    }

    protected function defaultBody(): array
    {
        $body = [
            'smtp_port' => $this->smtp_port,
            'has_adult_content_protection' => $this->has_adult_content_protection,
            'has_phishing_protection' => $this->has_phishing_protection,
            'has_executable_protection' => $this->has_executable_protection,
            'has_virus_protection' => $this->has_virus_protection,
            'has_recipient_verification' => $this->has_recipient_verification,
            'ignore_mx_check' => $this->ignore_mx_check,
            'has_delivery_logs' => $this->has_delivery_logs,
            'retention_days' => $this->retention_days,
            'bounce_webhook' => $this->bounce_webhook,
            'max_quota_per_alias' => $this->max_quota_per_alias,
        ];

        return array_filter($body, static fn ($value) => $value !== null);
    }

    public function createDtoFromResponse(Response $response): DomainDto
    {
        return DomainDto::fromArray($response->json());
    }
}
