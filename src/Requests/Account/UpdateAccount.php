<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Account;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class UpdateAccount extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly ?string $display_name = null,
        private readonly ?string $locale = null,
        private readonly ?string $email = null,
        private readonly ?string $avatar_url = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/account';
    }

    protected function defaultBody(): array
    {
        $body = [];

        if ($this->display_name !== null) {
            $body['display_name'] = $this->display_name;
        }

        if ($this->locale !== null) {
            $body['locale'] = $this->locale;
        }

        if ($this->email !== null) {
            $body['email'] = $this->email;
        }

        if ($this->avatar_url !== null) {
            $body['avatar_url'] = $this->avatar_url;
        }

        return $body;
    }
}
