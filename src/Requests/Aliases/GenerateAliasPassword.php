<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class GenerateAliasPassword extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly ?string $new_password = null,
        private readonly ?string $password = null,
        private readonly ?bool $is_override = null,
        private readonly ?string $emailed_instructions = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/' . $this->domainId . '/aliases/' . $this->aliasId . '/generate-password';
    }

    protected function defaultBody(): array
    {
        $body = [];

        if ($this->new_password !== null) {
            $body['new_password'] = $this->new_password;
        }

        if ($this->password !== null) {
            $body['password'] = $this->password;
        }

        if ($this->is_override !== null) {
            $body['is_override'] = $this->is_override;
        }

        if ($this->emailed_instructions !== null) {
            $body['emailed_instructions'] = $this->emailed_instructions;
        }

        return $body;
    }
}
