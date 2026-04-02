<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Account;

use Noneo\Sdk\ForwardEmail\Dto\Account\AccountDto;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetAccount extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/account';
    }

    public function createDtoFromResponse(Response $response): AccountDto
    {
        return AccountDto::fromArray($response->json());
    }
}
