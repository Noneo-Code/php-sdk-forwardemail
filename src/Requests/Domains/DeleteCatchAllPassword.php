<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteCatchAllPassword extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $domainId,
        private readonly string $tokenId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/catch-all-passwords/%s', $this->domainId, $this->tokenId);
    }
}
