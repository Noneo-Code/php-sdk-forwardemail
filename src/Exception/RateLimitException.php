<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

use Noneo\Sdk\ForwardEmail\Support\RetryAfter;

/**
 * Trop de requêtes (429), une fois les nouvelles tentatives épuisées — ou
 * sans nouvelle tentative, quand le délai annoncé dépasse une minute.
 */
final class RateLimitException extends ForwardEmailException
{
    /**
     * Délai avant de réessayer, en secondes : `Retry-After` s'il est fourni,
     * sinon le temps restant avant la fin de la fenêtre de quota
     * (`X-RateLimit-Reset`) ; `null` si Forward Email n'annonce ni l'un ni
     * l'autre.
     */
    public function retryAfter(): ?int
    {
        $headers = $this->responseHeaders();

        return RetryAfter::fromHeaders($headers['Retry-After'] ?? null, $headers['X-RateLimit-Reset'] ?? null);
    }
}
