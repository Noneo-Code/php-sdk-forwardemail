<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Folders;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Liste des dossiers — `GET /v1/folders`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListFolders extends Request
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
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
        private readonly ?bool $subscribed = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/folders';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'page' => $this->page,
            'limit' => $this->limit,
            'subscribed' => $this->subscribed,
        ]);
    }
}
