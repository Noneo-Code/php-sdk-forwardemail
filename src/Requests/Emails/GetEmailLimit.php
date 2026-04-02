<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Noneo\Sdk\ForwardEmail\Dto\Email\EmailLimitDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetEmailLimit extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/emails/limit';
    }

    public function createDtoFromResponse(Response $response): EmailLimitDto
    {
        return EmailLimitDto::fromArray($response->json());
    }
}
