<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Utils;

use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\PagedPaginator;

class PagedPaginatorForwardEmail extends PagedPaginator
{
    protected ?int $perPageLimit = 25;

    protected function isLastPage(Response $response): bool
    {
        $items = $response->json();

        if (! is_array($items)) {
            return true;
        }

        return count($items) < ($this->perPageLimit ?? 25);
    }

    protected function getPageItems(Response $response, Request $request): array
    {
        return $response->json() ?? [];
    }

    protected function applyPagination(Request $request): Request
    {
        $request->query()->add('page', $this->currentPage);

        if ($this->perPageLimit !== null) {
            $request->query()->add('limit', $this->perPageLimit);
        }

        return $request;
    }
}
