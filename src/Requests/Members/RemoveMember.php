<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Members;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class RemoveMember extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $domainId,
        private readonly string $memberId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/members/' . $this->memberId;
    }
}
