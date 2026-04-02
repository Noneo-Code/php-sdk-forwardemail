<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\SieveScripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteSieveScript extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly string $scriptId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/aliases/%s/sieve/%s', $this->domainId, $this->aliasId, $this->scriptId);
    }
}
