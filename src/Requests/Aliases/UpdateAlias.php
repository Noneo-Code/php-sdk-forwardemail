<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mettre à jour l'alias du domaine — `PUT /v1/domains/{domain_id}/aliases/{alias_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateAlias extends Request implements HasBody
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
     * @param string|list<string>|null $recipients
     * @param string|list<string>|null $labels
     */
    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly ?string $name = null,
        private readonly string|array|null $recipients = null,
        private readonly ?string $description = null,
        private readonly string|array|null $labels = null,
        private readonly ?bool $hasRecipientVerification = null,
        private readonly ?bool $isEnabled = null,
        private readonly ?float $errorCodeIfDisabled = null,
        private readonly ?bool $hasImap = null,
        private readonly ?bool $hasPgp = null,
        private readonly ?string $publicKey = null,
        private readonly ?bool $hasSmime = null,
        private readonly ?string $smimeCertificate = null,
        private readonly ?bool $hasWkdDisabled = null,
        private readonly ?string $maxQuota = null,
        private readonly ?bool $vacationResponderIsEnabled = null,
        private readonly ?string $vacationResponderStartDate = null,
        private readonly ?string $vacationResponderEndDate = null,
        private readonly ?string $vacationResponderSubject = null,
        private readonly ?string $vacationResponderMessage = null,
        private readonly ?int $retention = null,
        private readonly ?int $smtpLimit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/aliases/'.rawurlencode($this->aliasId);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'name' => $this->name,
            'recipients' => $this->recipients,
            'description' => $this->description,
            'labels' => $this->labels,
            'has_recipient_verification' => $this->hasRecipientVerification,
            'is_enabled' => $this->isEnabled,
            'error_code_if_disabled' => $this->errorCodeIfDisabled,
            'has_imap' => $this->hasImap,
            'has_pgp' => $this->hasPgp,
            'public_key' => $this->publicKey,
            'has_smime' => $this->hasSmime,
            'smime_certificate' => $this->smimeCertificate,
            'has_wkd_disabled' => $this->hasWkdDisabled,
            'max_quota' => $this->maxQuota,
            'vacation_responder_is_enabled' => $this->vacationResponderIsEnabled,
            'vacation_responder_start_date' => $this->vacationResponderStartDate,
            'vacation_responder_end_date' => $this->vacationResponderEndDate,
            'vacation_responder_subject' => $this->vacationResponderSubject,
            'vacation_responder_message' => $this->vacationResponderMessage,
            'retention' => $this->retention,
            'smtp_limit' => $this->smtpLimit,
        ]);
    }
}
