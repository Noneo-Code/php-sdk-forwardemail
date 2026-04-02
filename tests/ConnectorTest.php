<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\ForwardEmailAlias;
use Noneo\Sdk\ForwardEmail\Resource\Accounts;
use Noneo\Sdk\ForwardEmail\Resource\AliasAccounts;
use Noneo\Sdk\ForwardEmail\Resource\Aliases;
use Noneo\Sdk\ForwardEmail\Resource\AliasSieveScripts;
use Noneo\Sdk\ForwardEmail\Resource\CalendarEvents;
use Noneo\Sdk\ForwardEmail\Resource\Calendars;
use Noneo\Sdk\ForwardEmail\Resource\Contacts;
use Noneo\Sdk\ForwardEmail\Resource\Domains;
use Noneo\Sdk\ForwardEmail\Resource\Emails;
use Noneo\Sdk\ForwardEmail\Resource\Folders;
use Noneo\Sdk\ForwardEmail\Resource\Invites;
use Noneo\Sdk\ForwardEmail\Resource\Logs;
use Noneo\Sdk\ForwardEmail\Resource\Members;
use Noneo\Sdk\ForwardEmail\Resource\Messages;
use Noneo\Sdk\ForwardEmail\Resource\SieveScripts;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Auth\BasicAuthenticator;

class ConnectorTest extends TestCase
{
    #[Test]
    public function forward_email_resolves_base_url(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertSame('https://api.forwardemail.net', $connector->resolveBaseUrl());
    }

    #[Test]
    public function forward_email_uses_basic_auth_with_api_key(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $authenticator = $connector->getAuthenticator();

        $this->assertInstanceOf(BasicAuthenticator::class, $authenticator);
    }

    #[Test]
    public function forward_email_accounts_returns_accounts_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(Accounts::class, $connector->accounts());
    }

    #[Test]
    public function forward_email_domains_returns_domains_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(Domains::class, $connector->domains());
    }

    #[Test]
    public function forward_email_aliases_returns_aliases_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(Aliases::class, $connector->aliases());
    }

    #[Test]
    public function forward_email_invites_returns_invites_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(Invites::class, $connector->invites());
    }

    #[Test]
    public function forward_email_members_returns_members_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(Members::class, $connector->members());
    }

    #[Test]
    public function forward_email_emails_returns_emails_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(Emails::class, $connector->emails());
    }

    #[Test]
    public function forward_email_logs_returns_logs_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(Logs::class, $connector->logs());
    }

    #[Test]
    public function forward_email_sieve_scripts_returns_sieve_scripts_resource(): void
    {
        $connector = new ForwardEmail('test-api-key');

        $this->assertInstanceOf(SieveScripts::class, $connector->sieveScripts());
    }

    #[Test]
    public function forward_email_alias_resolves_base_url(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertSame('https://api.forwardemail.net', $connector->resolveBaseUrl());
    }

    #[Test]
    public function forward_email_alias_uses_basic_auth_with_username_and_password(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $authenticator = $connector->getAuthenticator();

        $this->assertInstanceOf(BasicAuthenticator::class, $authenticator);
    }

    #[Test]
    public function forward_email_alias_accounts_returns_alias_accounts_resource(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertInstanceOf(AliasAccounts::class, $connector->accounts());
    }

    #[Test]
    public function forward_email_alias_contacts_returns_contacts_resource(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertInstanceOf(Contacts::class, $connector->contacts());
    }

    #[Test]
    public function forward_email_alias_calendars_returns_calendars_resource(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertInstanceOf(Calendars::class, $connector->calendars());
    }

    #[Test]
    public function forward_email_alias_calendar_events_returns_calendar_events_resource(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertInstanceOf(CalendarEvents::class, $connector->calendarEvents());
    }

    #[Test]
    public function forward_email_alias_folders_returns_folders_resource(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertInstanceOf(Folders::class, $connector->folders());
    }

    #[Test]
    public function forward_email_alias_messages_returns_messages_resource(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertInstanceOf(Messages::class, $connector->messages());
    }

    #[Test]
    public function forward_email_alias_sieve_scripts_returns_alias_sieve_scripts_resource(): void
    {
        $connector = new ForwardEmailAlias('user@example.com', 'password123');

        $this->assertInstanceOf(AliasSieveScripts::class, $connector->sieveScripts());
    }
}
