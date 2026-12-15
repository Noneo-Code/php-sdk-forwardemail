<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Invites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Accepter l'invitation de domaine — `GET /v1/domains/{domain_id}/invites/{token}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class AcceptInvite extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $domainId,
        #[\SensitiveParameter] private readonly string $token,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/invites/'.rawurlencode($this->token);
    }
}
