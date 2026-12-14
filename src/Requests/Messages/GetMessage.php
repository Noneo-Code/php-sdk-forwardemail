<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Récupérer le message — `GET /v1/messages/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetMessage extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $id,
        private readonly ?bool $eml = null,
        private readonly ?bool $nodemailer = null,
        private readonly ?bool $attachments = null,
        private readonly ?bool $raw = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/messages/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'eml' => $this->eml,
            'nodemailer' => $this->nodemailer,
            'attachments' => $this->attachments,
            'raw' => $this->raw,
        ]);
    }
}
