<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Members\RemoveMember;
use Noneo\Sdk\ForwardEmail\Requests\Members\UpdateMember;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Members extends BaseResource
{
    public function __construct(ForwardEmail $connector)
    {
        parent::__construct($connector);
    }

    public function updateMember(string $domainId, string $memberId, string $group): Response
    {
        return $this->connector->send(new UpdateMember($domainId, $memberId, $group));
    }

    public function removeMember(string $domainId, string $memberId): Response
    {
        return $this->connector->send(new RemoveMember($domainId, $memberId));
    }
}
