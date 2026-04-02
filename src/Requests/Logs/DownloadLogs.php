<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Logs;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DownloadLogs extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $domain = null,
        private readonly ?string $q = null,
        private readonly ?string $bounce_category = null,
        private readonly ?string $response_code = null,
        private readonly ?bool $always_send_email = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/logs/download';
    }

    protected function defaultQuery(): array
    {
        $query = [];

        if ($this->domain !== null) {
            $query['domain'] = $this->domain;
        }

        if ($this->q !== null) {
            $query['q'] = $this->q;
        }

        if ($this->bounce_category !== null) {
            $query['bounce_category'] = $this->bounce_category;
        }

        if ($this->response_code !== null) {
            $query['response_code'] = $this->response_code;
        }

        if ($this->always_send_email !== null) {
            $query['always_send_email'] = $this->always_send_email;
        }

        return $query;
    }
}
