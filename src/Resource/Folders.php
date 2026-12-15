<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Dto\FolderDto;
use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\CreateFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\DeleteFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\GetFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\ListFolders;
use Noneo\Sdk\ForwardEmail\Requests\Folders\UpdateFolder;

/**
 * Section « Folders » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Folders
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Liste des dossiers.
     *
     * `GET /v1/folders`
     *
     * Authentification : identifiants d'alias.
     *
     * @param int|null  $page       Nombre de pages de résultats à retourner
     * @param int|null  $limit      Nombre de résultats à afficher par page
     * @param bool|null $subscribed Filtrer les dossiers par statut d'abonnement
     *
     * @return list<FolderDto>
     */
    public function listFolders(
        ?int $page = null,
        ?int $limit = null,
        ?bool $subscribed = null,
    ): array {
        $response = $this->connector->send(new ListFolders(
            page: $page,
            limit: $limit,
            subscribed: $subscribed,
        ));

        return array_map(FolderDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Créer un dossier.
     *
     * `POST /v1/folders`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $path Chemin/nom du dossier
     */
    public function createFolder(string $path): FolderDto
    {
        $response = $this->connector->send(new CreateFolder(path: $path));

        return FolderDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Récupérer le dossier.
     *
     * `GET /v1/folders/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id ID ou chemin du dossier
     */
    public function getFolder(string $id): FolderDto
    {
        $response = $this->connector->send(new GetFolder(id: $id));

        return FolderDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Dossier de mise à jour.
     *
     * `PUT /v1/folders/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id   ID ou chemin du dossier
     * @param string $path Nouveau chemin/nom du dossier
     */
    public function updateFolder(string $id, string $path): FolderDto
    {
        $response = $this->connector->send(new UpdateFolder(id: $id, path: $path));

        return FolderDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Supprimer le dossier.
     *
     * `DELETE /v1/folders/{id}`
     *
     * Authentification : identifiants d'alias.
     *
     * @param string $id ID ou chemin du dossier
     */
    public function deleteFolder(string $id): FolderDto
    {
        $response = $this->connector->send(new DeleteFolder(id: $id));

        return FolderDto::fromArray(ResponseDecoder::object($response));
    }
}
