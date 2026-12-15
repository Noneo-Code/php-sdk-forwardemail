<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Concerns;

use Noneo\Sdk\ForwardEmail\Exception\ForwardEmailException;
use Saloon\Enums\PipeOrder;
use Saloon\Http\PendingRequest;
use Saloon\Http\Response;

trait HandlesForwardEmailErrors
{
    /**
     * Équivalent du plugin `AlwaysThrowOnErrors` de Saloon, réécrit ici pour
     * une seule raison : sa closure ne marque pas la `Response` comme sensible,
     * si bien qu'elle afficherait la clé d'API ou le mot de passe de l'alias
     * dans les arguments de trace de toute exception levée. La nôtre le fait.
     */
    public function bootHandlesForwardEmailErrors(PendingRequest $pendingRequest): void
    {
        $pendingRequest->middleware()->onResponse(
            callable: static fn (#[\SensitiveParameter] Response $response) => $response->throw(),
            name: 'forwardEmailThrowOnErrors',
            order: PipeOrder::LAST,
        );
    }

    /**
     * Le seuil est à 300, pas à 400 : les redirections n'étant pas suivies, un
     * 3xx est une réponse que l'appelant n'obtiendra jamais — le taire lui
     * rendrait un corps vide au lieu d'une erreur.
     */
    public function hasRequestFailed(#[\SensitiveParameter] Response $response): ?bool
    {
        return $response->status() >= 300;
    }

    /**
     * `$response` est marquée sensible : elle mène au `PendingRequest` et donc
     * à l'en-tête `Authorization`. Sans l'attribut, cette frame afficherait
     * les identifiants dans toute trace conservant ses arguments.
     */
    public function getRequestException(#[\SensitiveParameter] Response $response, ?\Throwable $senderException): ?\Throwable
    {
        return ForwardEmailException::fromResponse($response);
    }
}
