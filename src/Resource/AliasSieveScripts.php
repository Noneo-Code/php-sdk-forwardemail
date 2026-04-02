<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\ActivateAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\CreateAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\DeleteAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\GetAliasSieveScript;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\ListAliasSieveScripts;
use Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts\UpdateAliasSieveScript;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class AliasSieveScripts extends BaseResource
{
    public function __construct(ForwardEmailAlias $connector)
    {
        parent::__construct($connector);
    }

    public function listSieveScripts(): Response
    {
        return $this->connector->send(new ListAliasSieveScripts());
    }

    public function createSieveScript(
        string $name,
        string $content,
        ?string $description = null,
    ): Response {
        return $this->connector->send(new CreateAliasSieveScript($name, $content, $description));
    }

    public function getSieveScript(string $scriptId): Response
    {
        return $this->connector->send(new GetAliasSieveScript($scriptId));
    }

    public function updateSieveScript(
        string $scriptId,
        ?string $content = null,
        ?string $description = null,
        ?bool $activate = null,
    ): Response {
        return $this->connector->send(new UpdateAliasSieveScript($scriptId, $content, $description, $activate));
    }

    public function deleteSieveScript(string $scriptId): Response
    {
        return $this->connector->send(new DeleteAliasSieveScript($scriptId));
    }

    public function activateSieveScript(string $scriptId): Response
    {
        return $this->connector->send(new ActivateAliasSieveScript($scriptId));
    }
}
