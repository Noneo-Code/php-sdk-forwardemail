<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ActivateAliasSieveScript extends Request
{
    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $scriptId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/sieve-scripts/%s/activate', $this->scriptId);
    }

    public function createDtoFromResponse(Response $response): SieveScriptDto
    {
        return SieveScriptDto::fromArray($response->json());
    }
}
