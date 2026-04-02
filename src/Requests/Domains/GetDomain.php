<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetDomain extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $domainId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s', $this->domainId);
    }

    public function createDtoFromResponse(Response $response): DomainDto
    {
        return DomainDto::fromArray($response->json());
    }
}
