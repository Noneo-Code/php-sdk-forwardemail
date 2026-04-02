<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Invites\AcceptInvite;
use Noneo\Sdk\ForwardEmail\Requests\Invites\CreateInvite;
use Noneo\Sdk\ForwardEmail\Requests\Invites\RemoveInvite;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Invites extends BaseResource
{
    public function __construct(ForwardEmail $connector)
    {
        parent::__construct($connector);
    }

    public function acceptInvite(string $domainId): Response
    {
        return $this->connector->send(new AcceptInvite($domainId));
    }

    public function createInvite(string $domainId, string $email, ?string $group = null): Response
    {
        return $this->connector->send(new CreateInvite($domainId, $email, $group));
    }

    public function removeInvite(string $domainId, string $email): Response
    {
        return $this->connector->send(new RemoveInvite($domainId, $email));
    }
}
