<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\SieveScriptDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\ActivateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\CreateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\DeleteSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\GetSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\ListSieveScripts;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\UpdateSieveScript;

/**
 * Section « SieveScripts » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class SieveScripts
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste des scripts de tamisage.
     *
     * `GET /v1/domains/{domain_id}/aliases/{alias_id}/sieve`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId Identifiant ou nom de domaine
     * @param string $aliasId  Alias, identifiant ou nom
     *
     * @return list<SieveScriptDto>
     */
    public function listSieveScripts(string $domainId, string $aliasId): array
    {
        $response = $this->connector->send(new ListSieveScripts(domainId: $domainId, aliasId: $aliasId));

        return array_map(SieveScriptDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un script de tamisage.
     *
     * `POST /v1/domains/{domain_id}/aliases/{alias_id}/sieve`
     *
     * Authentification : clé d'API.
     *
     * @param string    $domainId Identifiant ou nom de domaine
     * @param string    $aliasId  Alias, identifiant ou nom
     * @param string    $name     Nom du script
     * @param string    $content  Contenu du script Sieve
     * @param bool|null $isActive Que le script soit actif
     * @param int|null  $priority Priorité du script (plus basse = priorité plus élevée)
     */
    public function createSieveScript(
        string $domainId,
        string $aliasId,
        string $name,
        string $content,
        ?bool $isActive = null,
        ?int $priority = null,
    ): SieveScriptDto {
        $response = $this->connector->send(new CreateSieveScript(
            domainId: $domainId,
            aliasId: $aliasId,
            name: $name,
            content: $content,
            isActive: $isActive,
            priority: $priority,
        ));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Obtenir le script Sieve.
     *
     * `GET /v1/domains/{domain_id}/aliases/{alias_id}/sieve/{script_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId Identifiant ou nom de domaine
     * @param string $aliasId  Alias, identifiant ou nom
     * @param string $scriptId ID ou nom du script de tamis
     */
    public function getSieveScript(
        string $domainId,
        string $aliasId,
        string $scriptId,
    ): SieveScriptDto {
        $response = $this->connector->send(new GetSieveScript(
            domainId: $domainId,
            aliasId: $aliasId,
            scriptId: $scriptId,
        ));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mise à jour du script Sieve.
     *
     * `PUT /v1/domains/{domain_id}/aliases/{alias_id}/sieve/{script_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string      $domainId    Identifiant ou nom de domaine
     * @param string      $aliasId     Alias, identifiant ou nom
     * @param string      $scriptId    ID ou nom du script de tamis
     * @param string|null $content     Contenu du script Sieve
     * @param string|null $description Description du script
     * @param bool|null   $activate    Faut-il activer le script après la mise à jour ?
     */
    public function updateSieveScript(
        string $domainId,
        string $aliasId,
        string $scriptId,
        ?string $content = null,
        ?string $description = null,
        ?bool $activate = null,
    ): SieveScriptDto {
        $response = $this->connector->send(new UpdateSieveScript(
            domainId: $domainId,
            aliasId: $aliasId,
            scriptId: $scriptId,
            content: $content,
            description: $description,
            activate: $activate,
        ));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer le script de tamisage.
     *
     * `DELETE /v1/domains/{domain_id}/aliases/{alias_id}/sieve/{script_id}`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId Identifiant ou nom de domaine
     * @param string $aliasId  Alias, identifiant ou nom
     * @param string $scriptId ID ou nom du script de tamis
     */
    public function deleteSieveScript(
        string $domainId,
        string $aliasId,
        string $scriptId,
    ): mixed {
        $response = $this->connector->send(new DeleteSieveScript(
            domainId: $domainId,
            aliasId: $aliasId,
            scriptId: $scriptId,
        ));

        return ResponseDecoder::value($response);
    }

    /**
     * Activer le script Sieve.
     *
     * `POST /v1/domains/{domain_id}/aliases/{alias_id}/sieve/{script_id}/activate`
     *
     * Authentification : clé d'API.
     *
     * @param string $domainId Identifiant ou nom de domaine
     * @param string $aliasId  Alias, identifiant ou nom
     * @param string $scriptId ID ou nom du script de tamis
     */
    public function activateSieveScript(
        string $domainId,
        string $aliasId,
        string $scriptId,
    ): SieveScriptDto {
        $response = $this->connector->send(new ActivateSieveScript(
            domainId: $domainId,
            aliasId: $aliasId,
            scriptId: $scriptId,
        ));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }
}
