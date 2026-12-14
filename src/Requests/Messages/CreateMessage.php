<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Créer un message — `POST /v1/messages`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateMessage extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::POST;

    /**
     * @param string|list<string>|null        $to
     * @param string|list<string>|null        $cc
     * @param string|list<string>|null        $bcc
     * @param list<array<string, mixed>>|null $attachments
     * @param string|list<string>|null        $flags
     * @param string|list<string>|null        $labels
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
        private readonly ?string $folder = null,
        private readonly string|array|null $flags = null,
        private readonly string|array|null $labels = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/messages';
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
            'folder' => $this->folder,
            'flags' => $this->flags,
            'labels' => $this->labels,
        ]);
    }
}
