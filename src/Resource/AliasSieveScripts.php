<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\SieveScriptDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\ActivateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\CreateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\DeleteSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\GetSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\ListSieveScripts;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\UpdateSieveScript;

/**
 * Section « AliasSieveScripts » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class AliasSieveScripts
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste des scripts Sieve (authentification par alias).
     *
     * `GET /v1/sieve-scripts`
     *
     * Authentification : identifiants d'alias.
     *
     * @return list<SieveScriptDto>
     */
    public function listSieveScripts(): array
    {
        $response = $this->connector->send(new ListSieveScripts());

        return array_map(SieveScriptDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un script Sieve (authentification par alias).
     *
     * `POST /v1/sieve-scripts`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string      $name        Nom du script
     * @param string      $content     Contenu du script Sieve
     * @param string|null $description Description du script
     */
    public function createSieveScript(
        string $name,
        string $content,
        ?string $description = null,
    ): SieveScriptDto {
        $response = $this->connector->send(new CreateSieveScript(
            name: $name,
            content: $content,
            description: $description,
        ));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Obtenir le script Sieve (authentification par alias).
     *
     * `GET /v1/sieve-scripts/{script_id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $scriptId ID ou nom du script de tamis
     */
    public function getSieveScript(string $scriptId): SieveScriptDto
    {
        $response = $this->connector->send(new GetSieveScript(scriptId: $scriptId));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Mise à jour du script Sieve (authentification par alias).
     *
     * `PUT /v1/sieve-scripts/{script_id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string      $scriptId    ID ou nom du script de tamis
     * @param string|null $content     Contenu du script Sieve
     * @param string|null $description Description du script
     * @param bool|null   $activate    Faut-il activer le script après la mise à jour ?
     */
    public function updateSieveScript(
        string $scriptId,
        ?string $content = null,
        ?string $description = null,
        ?bool $activate = null,
    ): SieveScriptDto {
        $response = $this->connector->send(new UpdateSieveScript(
            scriptId: $scriptId,
            content: $content,
            description: $description,
            activate: $activate,
        ));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer le script Sieve (authentification par alias).
     *
     * `DELETE /v1/sieve-scripts/{script_id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $scriptId ID ou nom du script de tamis
     */
    public function deleteSieveScript(string $scriptId): mixed
    {
        $response = $this->connector->send(new DeleteSieveScript(scriptId: $scriptId));

        return ResponseDecoder::value($response);
    }

    /**
     * Activer le script Sieve (authentification par alias).
     *
     * `POST /v1/sieve-scripts/{script_id}/activate`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $scriptId ID ou nom du script de tamis
     */
    public function activateSieveScript(string $scriptId): SieveScriptDto
    {
        $response = $this->connector->send(new ActivateSieveScript(scriptId: $scriptId));

        return SieveScriptDto::fromArray(ResponseDecoder::object($response));
    }
}
