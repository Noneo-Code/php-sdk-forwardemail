<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

/**
 * Points d'entrée de la façade {@see \Noneo\Sdk\ForwardEmail\ForwardEmail}, un par section de l'API.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
trait ResourceAccessors
{
    public function accounts(): Accounts
    {
        return new Accounts($this->connector);
    }

    public function aliasSieveScripts(): AliasSieveScripts
    {
        return new AliasSieveScripts($this->connector);
    }

    public function aliases(): Aliases
    {
        return new Aliases($this->connector);
    }

    public function calendarEvents(): CalendarEvents
    {
        return new CalendarEvents($this->connector);
    }

    public function calendars(): Calendars
    {
        return new Calendars($this->connector);
    }

    public function contacts(): Contacts
    {
        return new Contacts($this->connector);
    }

    public function domains(): Domains
    {
        return new Domains($this->connector);
    }

    public function emails(): Emails
    {
        return new Emails($this->connector);
    }

    public function encrypt(): Encrypt
    {
        return new Encrypt($this->connector);
    }

    public function folders(): Folders
    {
        return new Folders($this->connector);
    }

    public function invites(): Invites
    {
        return new Invites($this->connector);
    }

    public function logs(): Logs
    {
        return new Logs($this->connector);
    }

    public function members(): Members
    {
        return new Members($this->connector);
    }

    public function messages(): Messages
    {
        return new Messages($this->connector);
    }

    public function pushTokens(): PushTokens
    {
        return new PushTokens($this->connector);
    }

    public function sieveScripts(): SieveScripts
    {
        return new SieveScripts($this->connector);
    }
}
