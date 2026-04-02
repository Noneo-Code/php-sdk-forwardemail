<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\SieveScripts;

use Noneo\Sdk\ForwardEmail\Dto\SieveScript\SieveScriptDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ActivateSieveScript extends Request
{
    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly string $scriptId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/aliases/%s/sieve/%s/activate', $this->domainId, $this->aliasId, $this->scriptId);
    }

    public function createDtoFromResponse(Response $response): SieveScriptDto
    {
        return SieveScriptDto::fromArray($response->json());
    }
}
