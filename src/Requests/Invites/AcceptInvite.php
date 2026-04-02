<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Invites;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class AcceptInvite extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $domainId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/invites';
    }
}
