<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Encrypt;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class EncryptRecord extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $input,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/encrypt';
    }

    protected function defaultBody(): array
    {
        return [
            'input' => $this->input,
        ];
    }
}
