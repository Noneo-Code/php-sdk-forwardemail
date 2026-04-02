<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Dto\Message\MessageDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class DeleteMessage extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/messages/%s', $this->id);
    }

    public function createDtoFromResponse(Response $response): MessageDto
    {
        return MessageDto::fromArray($response->json());
    }
}
