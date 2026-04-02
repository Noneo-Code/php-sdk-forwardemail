<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateCatchAllPassword extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domainId,
        private readonly ?string $new_password = null,
        private readonly ?string $description = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/v1/domains/%s/catch-all-passwords', $this->domainId);
    }

    protected function defaultBody(): array
    {
        $body = [
            'new_password' => $this->new_password,
            'description' => $this->description,
        ];

        return array_filter($body, static fn ($value) => $value !== null);
    }
}
