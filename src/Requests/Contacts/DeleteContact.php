<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Contacts;

use Noneo\Sdk\ForwardEmail\Dto\Contact\ContactDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class DeleteContact extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/contacts/' . $this->id;
    }

    public function createDtoFromResponse(Response $response): ContactDto
    {
        return ContactDto::fromArray($response->json());
    }
}
