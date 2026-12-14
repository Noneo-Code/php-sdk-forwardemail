<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Créer un domaine — `POST /v1/domains`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateDomain extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domain,
        private readonly ?string $teamDomain = null,
        private readonly ?string $plan = null,
        private readonly mixed $catchall = null,
        private readonly ?bool $hasAdultContentProtection = null,
        private readonly ?bool $hasPhishingProtection = null,
        private readonly ?bool $hasExecutableProtection = null,
        private readonly ?bool $hasVirusProtection = null,
        private readonly ?bool $hasRecipientVerification = null,
        private readonly ?bool $ignoreMxCheck = null,
        private readonly ?bool $allowSubdomainForwarding = null,
        private readonly ?bool $hasDeliveryLogs = null,
        private readonly ?int $retentionDays = null,
        private readonly mixed $bounceWebhook = null,
        private readonly ?string $maxQuotaPerAlias = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'domain' => $this->domain,
            'team_domain' => $this->teamDomain,
            'plan' => $this->plan,
            'catchall' => $this->catchall,
            'has_adult_content_protection' => $this->hasAdultContentProtection,
            'has_phishing_protection' => $this->hasPhishingProtection,
            'has_executable_protection' => $this->hasExecutableProtection,
            'has_virus_protection' => $this->hasVirusProtection,
            'has_recipient_verification' => $this->hasRecipientVerification,
            'ignore_mx_check' => $this->ignoreMxCheck,
            'allow_subdomain_forwarding' => $this->allowSubdomainForwarding,
            'has_delivery_logs' => $this->hasDeliveryLogs,
            'retention_days' => $this->retentionDays,
            'bounce_webhook' => $this->bounceWebhook,
            'max_quota_per_alias' => $this->maxQuotaPerAlias,
        ]);
    }
}
