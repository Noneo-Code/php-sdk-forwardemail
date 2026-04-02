<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\ActivateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\CreateSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\DeleteSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\GetSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\ListSieveScripts;
use Noneo\Sdk\ForwardEmail\Requests\SieveScripts\UpdateSieveScript;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class SieveScripts extends BaseResource
{
    public function __construct(ForwardEmail $connector)
    {
        parent::__construct($connector);
    }

    public function listSieveScripts(string $domainId, string $aliasId): Response
    {
        return $this->connector->send(new ListSieveScripts($domainId, $aliasId));
    }

    public function createSieveScript(
        string $domainId,
        string $aliasId,
        string $name,
        string $content,
        ?bool $isActive = null,
        ?int $priority = null,
    ): Response {
        return $this->connector->send(new CreateSieveScript($domainId, $aliasId, $name, $content, $isActive, $priority));
    }

    public function getSieveScript(string $domainId, string $aliasId, string $scriptId): Response
    {
        return $this->connector->send(new GetSieveScript($domainId, $aliasId, $scriptId));
    }

    public function updateSieveScript(
        string $domainId,
        string $aliasId,
        string $scriptId,
        ?string $content = null,
        ?string $description = null,
        ?bool $activate = null,
    ): Response {
        return $this->connector->send(new UpdateSieveScript($domainId, $aliasId, $scriptId, $content, $description, $activate));
    }

    public function deleteSieveScript(string $domainId, string $aliasId, string $scriptId): Response
    {
        return $this->connector->send(new DeleteSieveScript($domainId, $aliasId, $scriptId));
    }

    public function activateSieveScript(string $domainId, string $aliasId, string $scriptId): Response
    {
        return $this->connector->send(new ActivateSieveScript($domainId, $aliasId, $scriptId));
    }
}
