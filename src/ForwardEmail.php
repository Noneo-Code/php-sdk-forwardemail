<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail;

use Noneo\Sdk\ForwardEmail\Requests\Encrypt\EncryptRecord;
use Noneo\Sdk\ForwardEmail\Resource\Accounts;
use Noneo\Sdk\ForwardEmail\Resource\Aliases;
use Noneo\Sdk\ForwardEmail\Resource\Domains;
use Noneo\Sdk\ForwardEmail\Resource\Emails;
use Noneo\Sdk\ForwardEmail\Resource\Invites;
use Noneo\Sdk\ForwardEmail\Resource\Logs;
use Noneo\Sdk\ForwardEmail\Resource\Members;
use Noneo\Sdk\ForwardEmail\Resource\SieveScripts;
use Noneo\Sdk\ForwardEmail\Utils\PagedPaginatorForwardEmail;
use Saloon\Http\Auth\BasicAuthenticator;
use Saloon\Http\Connector;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\HasPagination;
use Saloon\PaginationPlugin\PagedPaginator;

class ForwardEmail extends Connector implements HasPagination
{
    public function __construct(
        private readonly string $apiKey,
    ) {
    }

    public function resolveBaseUrl(): string
    {
        return 'https://api.forwardemail.net';
    }

    protected function defaultAuth(): BasicAuthenticator
    {
        return new BasicAuthenticator($this->apiKey, '');
    }

    public function accounts(): Accounts
    {
        return new Accounts($this);
    }

    public function domains(): Domains
    {
        return new Domains($this);
    }

    public function aliases(): Aliases
    {
        return new Aliases($this);
    }

    public function invites(): Invites
    {
        return new Invites($this);
    }

    public function members(): Members
    {
        return new Members($this);
    }

    public function emails(): Emails
    {
        return new Emails($this);
    }

    public function logs(): Logs
    {
        return new Logs($this);
    }

    public function sieveScripts(): SieveScripts
    {
        return new SieveScripts($this);
    }

    public function paginate(Request $request): PagedPaginator
    {
        return new PagedPaginatorForwardEmail($this, $request);
    }

    public function encrypt(string $input): Response
    {
        return $this->send(new EncryptRecord($input));
    }
}
