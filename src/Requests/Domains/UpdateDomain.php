<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mettre à jour le domaine — `PUT /v1/domains/{domain_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateDomain extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::PUT;

    /**
     * @param list<string>|null $allowlist
     * @param list<string>|null $denylist
     */
    public function __construct(
        private readonly string $domainId,
        private readonly mixed $smtpPort = null,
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
        private readonly ?bool $hasCustomS3 = null,
        private readonly ?string $s3Endpoint = null,
        private readonly ?string $s3AccessKeyId = null,
        #[\SensitiveParameter] private readonly ?string $s3SecretAccessKey = null,
        private readonly ?string $s3Region = null,
        private readonly ?string $s3Bucket = null,
        private readonly ?array $allowlist = null,
        private readonly ?array $denylist = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'smtp_port' => $this->smtpPort,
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
            'has_custom_s3' => $this->hasCustomS3,
            's3_endpoint' => $this->s3Endpoint,
            's3_access_key_id' => $this->s3AccessKeyId,
            's3_secret_access_key' => $this->s3SecretAccessKey,
            's3_region' => $this->s3Region,
            's3_bucket' => $this->s3Bucket,
            'allowlist' => $this->allowlist,
            'denylist' => $this->denylist,
        ]);
    }
}
