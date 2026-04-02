<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail;

use Noneo\Sdk\ForwardEmail\Resource\AliasAccounts;
use Noneo\Sdk\ForwardEmail\Resource\AliasSieveScripts;
use Noneo\Sdk\ForwardEmail\Resource\CalendarEvents;
use Noneo\Sdk\ForwardEmail\Resource\Calendars;
use Noneo\Sdk\ForwardEmail\Resource\Contacts;
use Noneo\Sdk\ForwardEmail\Resource\Folders;
use Noneo\Sdk\ForwardEmail\Resource\Messages;
use Saloon\Http\Auth\BasicAuthenticator;
use Saloon\Http\Connector;

class ForwardEmailAlias extends Connector
{
    public function __construct(
        private readonly string $username,
        private readonly string $password,
    ) {
    }

    public function resolveBaseUrl(): string
    {
        return 'https://api.forwardemail.net';
    }

    protected function defaultAuth(): BasicAuthenticator
    {
        return new BasicAuthenticator($this->username, $this->password);
    }

    public function accounts(): AliasAccounts
    {
        return new AliasAccounts($this);
    }

    public function contacts(): Contacts
    {
        return new Contacts($this);
    }

    public function calendars(): Calendars
    {
        return new Calendars($this);
    }

    public function calendarEvents(): CalendarEvents
    {
        return new CalendarEvents($this);
    }

    public function folders(): Folders
    {
        return new Folders($this);
    }

    public function messages(): Messages
    {
        return new Messages($this);
    }

    public function sieveScripts(): AliasSieveScripts
    {
        return new AliasSieveScripts($this);
    }
}
