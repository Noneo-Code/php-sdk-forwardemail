<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Noneo\Sdk\ForwardEmail\Dto\Email\EmailDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetEmail extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/emails/' . $this->id;
    }

    public function createDtoFromResponse(Response $response): EmailDto
    {
        return EmailDto::fromArray($response->json());
    }
}
