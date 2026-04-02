<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Folders;

use Noneo\Sdk\ForwardEmail\Dto\Folder\FolderDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListFolders extends Request implements Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
        private readonly ?bool $subscribed = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/folders';
    }

    public function defaultQuery(): array
    {
        $query = [
            'page' => $this->page,
            'limit' => $this->limit,
            'subscribed' => $this->subscribed,
        ];

        return array_filter($query, static fn ($value) => $value !== null);
    }

    /**
     * @return FolderDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => FolderDto::fromArray($data), $response->json());
    }
}
