<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Domain` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class DomainDto
{
    /**
     * @param array<array-key, mixed>|null $domainUpdates
     * @param list<string>|null            $allowlist
     * @param list<string>|null            $denylist
     * @param list<string>|null            $restrictedAliasNames
     * @param array<array-key, mixed>|null $members
     * @param array<array-key, mixed>|null $invites
     * @param array<array-key, mixed>      $raw                  corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?array $domainUpdates = null,
        public ?bool $hasPendingDomainUpdates = null,
        public ?bool $hasNewsletter = null,
        public ?bool $ignoreMxCheck = null,
        public ?bool $allowSubdomainForwarding = null,
        public ?bool $hasDeliveryLogs = null,
        public ?int $retentionDays = null,
        public ?bool $hasRegex = null,
        public ?bool $hasCatchall = null,
        public ?array $allowlist = null,
        public ?array $denylist = null,
        public ?array $restrictedAliasNames = null,
        public ?bool $hasAdultContentProtection = null,
        public ?bool $hasPhishingProtection = null,
        public ?bool $hasExecutableProtection = null,
        public ?bool $hasVirusProtection = null,
        public ?bool $isCatchallRegexDisabled = null,
        public ?bool $hasSmtp = null,
        public ?bool $isSmtpSuspended = null,
        public ?string $plan = null,
        public ?int $maxRecipientsPerAlias = null,
        public ?int $aliasDefaultSmtpLimit = null,
        public ?string $smtpPort = null,
        public ?array $members = null,
        public ?array $invites = null,
        public ?string $name = null,
        public ?bool $hasMxRecord = null,
        public ?bool $hasTxtRecord = null,
        public ?bool $hasDkimRecord = null,
        public ?bool $hasReturnPathRecord = null,
        public ?bool $hasDmarcRecord = null,
        public ?bool $hasStrictDmarc = null,
        public ?bool $hasSpfRecord = null,
        public ?bool $hasAutoconfigRecord = null,
        public ?bool $hasAutodiscoverRecord = null,
        public ?bool $hasRecipientVerification = null,
        public ?bool $hasCustomVerification = null,
        public ?bool $hasCustomS3 = null,
        public ?string $s3Endpoint = null,
        public ?string $s3Region = null,
        public ?string $s3Bucket = null,
        public ?bool $requireTlsInbound = null,
        public ?bool $hasTunnel = null,
        public ?string $verificationRecord = null,
        public ?string $id = null,
        public ?string $object = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null,
        public ?int $storageUsed = null,
        public ?int $storageUsedByAliases = null,
        public ?int $storageQuota = null,
        public ?DomainSmtpDnsRecordsDto $smtpDnsRecords = null,
        public ?string $zoneFile = null,
        public ?string $link = null,
        public array $raw = [],
    ) {
    }

    /**
     * Toute valeur absente ou d'un type inattendu devient `null` ; elle reste
     * lisible dans `raw`.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            domainUpdates: Cast::map($data['domain_updates'] ?? null),
            hasPendingDomainUpdates: Cast::bool($data['has_pending_domain_updates'] ?? null),
            hasNewsletter: Cast::bool($data['has_newsletter'] ?? null),
            ignoreMxCheck: Cast::bool($data['ignore_mx_check'] ?? null),
            allowSubdomainForwarding: Cast::bool($data['allow_subdomain_forwarding'] ?? null),
            hasDeliveryLogs: Cast::bool($data['has_delivery_logs'] ?? null),
            retentionDays: Cast::int($data['retention_days'] ?? null),
            hasRegex: Cast::bool($data['has_regex'] ?? null),
            hasCatchall: Cast::bool($data['has_catchall'] ?? null),
            allowlist: Cast::strings($data['allowlist'] ?? null),
            denylist: Cast::strings($data['denylist'] ?? null),
            restrictedAliasNames: Cast::strings($data['restricted_alias_names'] ?? null),
            hasAdultContentProtection: Cast::bool($data['has_adult_content_protection'] ?? null),
            hasPhishingProtection: Cast::bool($data['has_phishing_protection'] ?? null),
            hasExecutableProtection: Cast::bool($data['has_executable_protection'] ?? null),
            hasVirusProtection: Cast::bool($data['has_virus_protection'] ?? null),
            isCatchallRegexDisabled: Cast::bool($data['is_catchall_regex_disabled'] ?? null),
            hasSmtp: Cast::bool($data['has_smtp'] ?? null),
            isSmtpSuspended: Cast::bool($data['is_smtp_suspended'] ?? null),
            plan: Cast::string($data['plan'] ?? null),
            maxRecipientsPerAlias: Cast::int($data['max_recipients_per_alias'] ?? null),
            aliasDefaultSmtpLimit: Cast::int($data['alias_default_smtp_limit'] ?? null),
            smtpPort: Cast::string($data['smtp_port'] ?? null),
            members: Cast::map($data['members'] ?? null),
            invites: Cast::map($data['invites'] ?? null),
            name: Cast::string($data['name'] ?? null),
            hasMxRecord: Cast::bool($data['has_mx_record'] ?? null),
            hasTxtRecord: Cast::bool($data['has_txt_record'] ?? null),
            hasDkimRecord: Cast::bool($data['has_dkim_record'] ?? null),
            hasReturnPathRecord: Cast::bool($data['has_return_path_record'] ?? null),
            hasDmarcRecord: Cast::bool($data['has_dmarc_record'] ?? null),
            hasStrictDmarc: Cast::bool($data['has_strict_dmarc'] ?? null),
            hasSpfRecord: Cast::bool($data['has_spf_record'] ?? null),
            hasAutoconfigRecord: Cast::bool($data['has_autoconfig_record'] ?? null),
            hasAutodiscoverRecord: Cast::bool($data['has_autodiscover_record'] ?? null),
            hasRecipientVerification: Cast::bool($data['has_recipient_verification'] ?? null),
            hasCustomVerification: Cast::bool($data['has_custom_verification'] ?? null),
            hasCustomS3: Cast::bool($data['has_custom_s3'] ?? null),
            s3Endpoint: Cast::string($data['s3_endpoint'] ?? null),
            s3Region: Cast::string($data['s3_region'] ?? null),
            s3Bucket: Cast::string($data['s3_bucket'] ?? null),
            requireTlsInbound: Cast::bool($data['require_tls_inbound'] ?? null),
            hasTunnel: Cast::bool($data['has_tunnel'] ?? null),
            verificationRecord: Cast::string($data['verification_record'] ?? null),
            id: Cast::string($data['id'] ?? null),
            object: Cast::string($data['object'] ?? null),
            createdAt: Cast::dateTime($data['created_at'] ?? null),
            updatedAt: Cast::dateTime($data['updated_at'] ?? null),
            storageUsed: Cast::int($data['storage_used'] ?? null),
            storageUsedByAliases: Cast::int($data['storage_used_by_aliases'] ?? null),
            storageQuota: Cast::int($data['storage_quota'] ?? null),
            smtpDnsRecords: Cast::object($data['smtp_dns_records'] ?? null, DomainSmtpDnsRecordsDto::fromArray(...)),
            zoneFile: Cast::string($data['zone_file'] ?? null),
            link: Cast::string($data['link'] ?? null),
            raw: $data,
        );
    }
}
