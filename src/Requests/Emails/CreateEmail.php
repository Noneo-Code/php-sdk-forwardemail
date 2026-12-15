<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Créer un e-mail SMTP sortant — `POST /v1/emails`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateEmail extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth` ou `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth', 'AliasAuth'];

    protected Method $method = Method::POST;

    /**
     * @param string|list<string>|null        $to
     * @param string|list<string>|null        $cc
     * @param string|list<string>|null        $bcc
     * @param list<array<string, mixed>>|null $attachments
     * @param string|list<string>|null        $references
     * @param array<string, mixed>|null       $icalEvent
     * @param list<array<string, mixed>>|null $alternatives
     * @param array<string, mixed>|null       $list
     */
    public function __construct(
        private readonly ?string $from = null,
        private readonly string|array|null $to = null,
        private readonly string|array|null $cc = null,
        private readonly string|array|null $bcc = null,
        private readonly ?string $subject = null,
        private readonly ?string $text = null,
        private readonly ?string $html = null,
        private readonly ?array $attachments = null,
        private readonly ?string $sender = null,
        private readonly ?string $replyTo = null,
        private readonly ?string $inReplyTo = null,
        private readonly string|array|null $references = null,
        private readonly ?bool $attachDataUrls = null,
        private readonly ?string $watchHtml = null,
        private readonly ?string $amp = null,
        private readonly ?array $icalEvent = null,
        private readonly ?array $alternatives = null,
        private readonly ?string $encoding = null,
        private readonly ?string $raw = null,
        private readonly ?string $textEncoding = null,
        private readonly ?string $priority = null,
        private readonly mixed $headersValue = null,
        private readonly ?string $messageId = null,
        private readonly ?string $date = null,
        private readonly ?array $list = null,
        private readonly ?bool $requireTLS = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/emails';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'from' => $this->from,
            'to' => $this->to,
            'cc' => $this->cc,
            'bcc' => $this->bcc,
            'subject' => $this->subject,
            'text' => $this->text,
            'html' => $this->html,
            'attachments' => $this->attachments,
            'sender' => $this->sender,
            'replyTo' => $this->replyTo,
            'inReplyTo' => $this->inReplyTo,
            'references' => $this->references,
            'attachDataUrls' => $this->attachDataUrls,
            'watchHtml' => $this->watchHtml,
            'amp' => $this->amp,
            'icalEvent' => $this->icalEvent,
            'alternatives' => $this->alternatives,
            'encoding' => $this->encoding,
            'raw' => $this->raw,
            'textEncoding' => $this->textEncoding,
            'priority' => $this->priority,
            'headers' => $this->headersValue,
            'messageId' => $this->messageId,
            'date' => $this->date,
            'list' => $this->list,
            'requireTLS' => $this->requireTLS,
        ]);
    }
}
