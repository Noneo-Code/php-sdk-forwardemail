<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Folders;

use Noneo\Sdk\ForwardEmail\Dto\Folder\FolderDto;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateFolder extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $path,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/folders';
    }

    protected function defaultBody(): array
    {
        return [
            'path' => $this->path,
        ];
    }

    public function createDtoFromResponse(Response $response): FolderDto
    {
        return FolderDto::fromArray($response->json());
    }
}
