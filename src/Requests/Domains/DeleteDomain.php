<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteDomain extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $domainId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s', $this->domainId);
    }
}
