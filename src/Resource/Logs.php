<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Logs\DownloadLogs;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Logs extends BaseResource
{
    public function __construct(ForwardEmail $connector)
    {
        parent::__construct($connector);
    }

    public function downloadLogs(
        ?string $domain = null,
        ?string $q = null,
        ?string $bounce_category = null,
        ?string $response_code = null,
        ?bool $always_send_email = null,
    ): Response {
        return $this->connector->send(new DownloadLogs($domain, $q, $bounce_category, $response_code, $always_send_email));
    }
}
