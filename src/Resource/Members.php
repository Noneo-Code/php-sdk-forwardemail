<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\MemberDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Members\RemoveMember;
use Noneo\Sdk\ForwardEmail\Requests\Members\UpdateMember;

/**
 * Section « Members » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Members
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Mettre à jour le membre du domaine.
     *
     * `PUT /v1/domains/{domain_id}/members/{member_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string      $domainId ID de domaine
     * @param string      $memberId Identifiant de membre
     * @param string|null $group    Groupe auquel mettre à jour l'utilisateur en tant qu'adhérent au domaine (peut être l'un des groupes suivants : « admin » ou « user »)
     */
    public function updateMember(
        string $domainId,
        string $memberId,
        ?string $group = null,
    ): MemberDto {
        $response = $this->connector->send(new UpdateMember(
            domainId: $domainId,
            memberId: $memberId,
            group: $group,
        ));

        return MemberDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer un membre du domaine.
     *
     * `DELETE /v1/domains/{domain_id}/members/{member_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId ID de domaine
     * @param string $memberId Identifiant de membre
     *
     * @return array<array-key, mixed>
     */
    public function removeMember(string $domainId, string $memberId): array
    {
        $response = $this->connector->send(new RemoveMember(domainId: $domainId, memberId: $memberId));

        return ResponseDecoder::object($response);
    }
}
