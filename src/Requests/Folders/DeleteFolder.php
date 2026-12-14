<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Folders;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Supprimer le dossier — `DELETE /v1/folders/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteFolder extends Request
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
        return '/v1/folders/'.rawurlencode($this->id);
    }
}
