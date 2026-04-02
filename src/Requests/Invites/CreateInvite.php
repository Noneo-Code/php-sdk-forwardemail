<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Invites;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateInvite extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domainId,
        private readonly string $email,
        private readonly ?string $group = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/invites';
    }

    protected function defaultBody(): array
    {
        $body = [
            'email' => $this->email,
        ];

        if ($this->group !== null) {
            $body['group'] = $this->group;
        }

        return $body;
    }
}
