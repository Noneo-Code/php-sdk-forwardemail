<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Schéma `Email.envelope` de la spec Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class EmailEnvelopeDto
{
    /**
     * @param list<string>|null       $to
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $from = null,
        public ?array $to = null,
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
            from: Cast::string($data['from'] ?? null),
            to: Cast::strings($data['to'] ?? null),
            raw: $data,
        );
    }
}
