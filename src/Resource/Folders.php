<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Folders\CreateFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\DeleteFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\GetFolder;
use Noneo\Sdk\ForwardEmail\Requests\Folders\ListFolders;
use Noneo\Sdk\ForwardEmail\Requests\Folders\UpdateFolder;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Folders extends BaseResource
{
    public function __construct(ForwardEmailAlias $connector)
    {
        parent::__construct($connector);
    }

    public function listFolders(
        ?int $page = null,
        ?int $limit = null,
        ?bool $subscribed = null,
    ): Response {
        return $this->connector->send(new ListFolders($page, $limit, $subscribed));
    }

    public function createFolder(string $path): Response
    {
        return $this->connector->send(new CreateFolder($path));
    }

    public function getFolder(string $id): Response
    {
        return $this->connector->send(new GetFolder($id));
    }

    public function updateFolder(string $id, string $path): Response
    {
        return $this->connector->send(new UpdateFolder($id, $path));
    }

    public function deleteFolder(string $id): Response
    {
        return $this->connector->send(new DeleteFolder($id));
    }
}
