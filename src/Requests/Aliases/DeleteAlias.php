<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteAlias extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/aliases/' . $this->aliasId;
    }
}
