<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\Account\GetAccount;
use Noneo\Sdk\ForwardEmail\Requests\Account\UpdateAccount;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class AliasAccounts extends BaseResource
{
    public function __construct(ForwardEmailAlias $connector)
    {
        parent::__construct($connector);
    }

    public function getAccount(): Response
    {
        return $this->connector->send(new GetAccount());
    }

    public function updateAccount(
        ?string $displayName = null,
        ?string $locale = null,
        ?string $email = null,
        ?string $avatarUrl = null,
    ): Response {
        return $this->connector->send(new UpdateAccount($displayName, $locale, $email, $avatarUrl));
    }
}
