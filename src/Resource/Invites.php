<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\InviteDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Invites\AcceptInvite;
use Noneo\Sdk\ForwardEmail\Requests\Invites\CreateInvite;
use Noneo\Sdk\ForwardEmail\Requests\Invites\RemoveInvite;

/**
 * Section « Invites » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Invites
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Créer une invitation de domaine.
     *
     * `POST /v1/domains/{domain_id}/invites`
     *
     * Authentification : clé d'API.
     *
     * @param string      $domainId ID de domaine
     * @param string      $email    Adresse e-mail pour inviter à la liste des membres du domaine
     * @param string|null $group    Groupe auquel ajouter l'utilisateur au domaine (peut être l'un des groupes suivants : « admin » ou « user »)
     */
    public function createInvite(
        string $domainId,
        string $email,
        ?string $group = null,
    ): InviteDto {
        $response = $this->connector->send(new CreateInvite(
            domainId: $domainId,
            email: $email,
            group: $group,
        ));

        return InviteDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer l'invitation de domaine.
     *
     * `DELETE /v1/domains/{domain_id}/invites`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     * @param string $email    Adresse e-mail à supprimer de la liste des membres du domaine
     *
     * @return array<array-key, mixed>
     */
    public function removeInvite(string $domainId, string $email): array
    {
        $response = $this->connector->send(new RemoveInvite(domainId: $domainId, email: $email));

        return ResponseDecoder::object($response);
    }

    /**
     * Accepter l'invitation de domaine.
     *
     * `GET /v1/domains/{domain_id}/invites/{token}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     * @param string $token    Le jeton du lien d'invitation
     */
    public function acceptInvite(string $domainId, #[\SensitiveParameter] string $token): string
    {
        $response = $this->connector->send(new AcceptInvite(domainId: $domainId, token: $token));

        return ResponseDecoder::text($response);
    }
}
