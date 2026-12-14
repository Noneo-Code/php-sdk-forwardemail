<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer le message — `DELETE /v1/messages/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteMessage extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::DELETE;

    public function __construct(private readonly string $id)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/messages/'.rawurlencode($this->id);
    }
}
