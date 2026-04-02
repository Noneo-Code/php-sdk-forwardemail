<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteAliasSieveScript extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $scriptId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/sieve-scripts/%s', $this->scriptId);
    }
}
