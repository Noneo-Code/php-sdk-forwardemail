<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteEmail extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/emails/' . $this->id;
    }
}
