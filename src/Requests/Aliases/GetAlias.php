<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Noneo\Sdk\ForwardEmail\Dto\Alias\AliasDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetAlias extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/aliases/' . $this->aliasId;
    }

    public function createDtoFromResponse(Response $response): AliasDto
    {
        return AliasDto::fromArray($response->json());
    }
}
