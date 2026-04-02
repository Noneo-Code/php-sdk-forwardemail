<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\ForwardEmail;
use Noneo\Sdk\ForwardEmail\Requests\Domains\CreateCatchAllPassword;
use Noneo\Sdk\ForwardEmail\Requests\Domains\CreateDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\DeleteCatchAllPassword;
use Noneo\Sdk\ForwardEmail\Requests\Domains\DeleteDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\GetDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\ListCatchAllPasswords;
use Noneo\Sdk\ForwardEmail\Requests\Domains\ListDomains;
use Noneo\Sdk\ForwardEmail\Requests\Domains\TestS3Connection;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateAllowlist;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateDenylist;
use Noneo\Sdk\ForwardEmail\Requests\Domains\UpdateDomain;
use Noneo\Sdk\ForwardEmail\Requests\Domains\VerifyRecords;
use Noneo\Sdk\ForwardEmail\Requests\Domains\VerifySmtp;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Domains extends BaseResource
{
    public function __construct(ForwardEmail $connector)
    {
        parent::__construct($connector);
    }

    public function listDomains(
        ?string $q = null,
        ?string $domain = null,
        ?string $sort = null,
        ?int $page = null,
        ?int $limit = null,
    ): Response {
        return $this->connector->send(new ListDomains($q, $domain, $sort, $page, $limit));
    }

    public function createDomain(
        string $domain,
        ?string $plan = null,
        ?bool $catchall = null,
        ?bool $hasAdultContentProtection = null,
        ?bool $hasPhishingProtection = null,
        ?bool $hasExecutableProtection = null,
        ?bool $hasVirusProtection = null,
        ?bool $hasRecipientVerification = null,
        ?bool $ignoreMxCheck = null,
        ?bool $hasDeliveryLogs = null,
        ?int $retentionDays = null,
        ?string $bounceWebhook = null,
        ?int $maxQuotaPerAlias = null,
    ): Response {
        return $this->connector->send(new CreateDomain(
            $domain,
            $plan,
            $catchall,
            $hasAdultContentProtection,
            $hasPhishingProtection,
            $hasExecutableProtection,
            $hasVirusProtection,
            $hasRecipientVerification,
            $ignoreMxCheck,
            $hasDeliveryLogs,
            $retentionDays,
            $bounceWebhook,
            $maxQuotaPerAlias,
        ));
    }

    public function getDomain(string $domainId): Response
    {
        return $this->connector->send(new GetDomain($domainId));
    }

    public function updateDomain(
        string $domainId,
        ?string $smtpPort = null,
        ?bool $hasAdultContentProtection = null,
        ?bool $hasPhishingProtection = null,
        ?bool $hasExecutableProtection = null,
        ?bool $hasVirusProtection = null,
        ?bool $hasRecipientVerification = null,
        ?bool $ignoreMxCheck = null,
        ?bool $hasDeliveryLogs = null,
        ?int $retentionDays = null,
        ?string $bounceWebhook = null,
        ?int $maxQuotaPerAlias = null,
    ): Response {
        return $this->connector->send(new UpdateDomain(
            $domainId,
            $smtpPort,
            $hasAdultContentProtection,
            $hasPhishingProtection,
            $hasExecutableProtection,
            $hasVirusProtection,
            $hasRecipientVerification,
            $ignoreMxCheck,
            $hasDeliveryLogs,
            $retentionDays,
            $bounceWebhook,
            $maxQuotaPerAlias,
        ));
    }

    public function deleteDomain(string $domainId): Response
    {
        return $this->connector->send(new DeleteDomain($domainId));
    }

    public function verifyRecords(string $domainId): Response
    {
        return $this->connector->send(new VerifyRecords($domainId));
    }

    public function verifySmtp(string $domainId): Response
    {
        return $this->connector->send(new VerifySmtp($domainId));
    }

    public function testS3Connection(string $domainId): Response
    {
        return $this->connector->send(new TestS3Connection($domainId));
    }

    public function listCatchAllPasswords(string $domainId): Response
    {
        return $this->connector->send(new ListCatchAllPasswords($domainId));
    }

    public function createCatchAllPassword(
        string $domainId,
        ?string $newPassword = null,
        ?string $description = null,
    ): Response {
        return $this->connector->send(new CreateCatchAllPassword($domainId, $newPassword, $description));
    }

    public function deleteCatchAllPassword(string $domainId, string $tokenId): Response
    {
        return $this->connector->send(new DeleteCatchAllPassword($domainId, $tokenId));
    }

    public function updateAllowlist(string $domainId, array $allowlist): Response
    {
        return $this->connector->send(new UpdateAllowlist($domainId, $allowlist));
    }

    public function updateDenylist(string $domainId, array $denylist): Response
    {
        return $this->connector->send(new UpdateDenylist($domainId, $denylist));
    }
}
