<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListAliasSieveScripts extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/sieve-scripts';
    }

    /**
     * @return SieveScriptDto[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => SieveScriptDto::fromArray($data), $response->json());
    }
}
