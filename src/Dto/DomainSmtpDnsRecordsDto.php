<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Domain.smtp_dns_records` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class DomainSmtpDnsRecordsDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?DomainSmtpDnsRecordsDkimDto $dkim = null,
        public ?DomainSmtpDnsRecordsReturnPathDto $returnPath = null,
        public ?DomainSmtpDnsRecordsDmarcDto $dmarc = null,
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
            dkim: Cast::object($data['dkim'] ?? null, DomainSmtpDnsRecordsDkimDto::fromArray(...)),
            returnPath: Cast::object($data['return_path'] ?? null, DomainSmtpDnsRecordsReturnPathDto::fromArray(...)),
            dmarc: Cast::object($data['dmarc'] ?? null, DomainSmtpDnsRecordsDmarcDto::fromArray(...)),
            raw: $data,
        );
    }
}
