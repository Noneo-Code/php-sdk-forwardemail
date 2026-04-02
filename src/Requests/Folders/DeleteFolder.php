<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Folders;

use Noneo\Sdk\ForwardEmail\Dto\Folder\FolderDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class DeleteFolder extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/folders/%s', $this->id);
    }

    public function createDtoFromResponse(Response $response): FolderDto
    {
        return FolderDto::fromArray($response->json());
    }
}
