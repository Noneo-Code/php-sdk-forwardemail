<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateDomain extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domain,
        private readonly ?string $plan = null,
        private readonly ?bool $catchall = null,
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
        return '/v1/domains';
    }

    protected function defaultBody(): array
    {
        $body = [
            'domain' => $this->domain,
            'plan' => $this->plan,
            'catchall' => $this->catchall,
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
