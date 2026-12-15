<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Testing;

/**
 * Requête que le code sous test a envoyée au double.
 */
final readonly class RecordedRequest
{
    /**
     * @param string                       $path  chemin, comme dans la documentation Forward Email (`/v1/domains/example.com/aliases`)
     * @param array<array-key, mixed>      $query
     * @param array<array-key, mixed>|null $body  corps JSON, ou `null` s'il n'y en a pas
     */
    public function __construct(
        public string $method,
        public string $path,
        public array $query,
        public ?array $body,
    ) {
    }
}
