<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Noneo\Sdk\ForwardEmail\Dto\Email\EmailDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;

class ListEmails extends Request implements Paginatable
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $q = null,
        private readonly ?string $domain = null,
        private readonly ?bool $is_scheduled = null,
        private readonly ?string $sort = null,
        private readonly ?int $page = null,
        private readonly ?int $limit = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/emails';
    }

    protected function defaultQuery(): array
    {
        $query = [];

        if ($this->q !== null) {
            $query['q'] = $this->q;
        }

        if ($this->domain !== null) {
            $query['domain'] = $this->domain;
        }

        if ($this->is_scheduled !== null) {
            $query['is_scheduled'] = $this->is_scheduled;
        }

        if ($this->sort !== null) {
            $query['sort'] = $this->sort;
        }

        if ($this->page !== null) {
            $query['page'] = $this->page;
        }

        if ($this->limit !== null) {
            $query['limit'] = $this->limit;
        }

        return $query;
    }

    /**
     * @return EmailDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(
            fn (array $data) => EmailDto::fromArray($data),
            $response->json(),
        );
    }
}
