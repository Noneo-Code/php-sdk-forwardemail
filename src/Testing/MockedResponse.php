<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Testing;

/**
 * Réponse simulée, dans le vocabulaire du SDK : le consommateur ne touche
 * jamais `Saloon\Http\Faking\MockResponse`.
 */
final readonly class MockedResponse
{
    /**
     * @param array<array-key, mixed>|string $body    JSON à encoder, ou corps brut
     * @param array<string, string>          $headers en-têtes de réponse (`X-Page-Count`, `Retry-After`…)
     */
    public function __construct(
        public int $status,
        public array|string $body,
        public array $headers = [],
    ) {
    }
}
