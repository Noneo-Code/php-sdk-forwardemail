<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\SieveScripts;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListSieveScripts extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/aliases/%s/sieve', $this->domainId, $this->aliasId);
    }

    /**
     * @return SieveScriptDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => SieveScriptDto::fromArray($data), $response->json());
    }
}
