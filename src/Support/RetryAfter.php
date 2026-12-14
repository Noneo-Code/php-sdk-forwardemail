<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Support;

/**
 * Délai d'attente annoncé par une réponse : l'en-tête `Retry-After`, en
 * secondes (`120`) ou en date HTTP (`Wed, 21 Oct 2026 07:28:00 GMT`), et à
 * défaut l'en-tête `X-RateLimit-Reset` que portent les réponses de Forward
 * Email.
 *
 * @internal
 */
final class RetryAfter
{
    /**
     * En deçà, une valeur de `X-RateLimit-Reset` est un nombre de secondes ;
     * au-delà, un horodatage Unix. Forward Email envoie un horodatage
     * (`1797272323`), mais la convention varie d'un serveur à l'autre.
     */
    private const int TIMESTAMP_THRESHOLD = 1_000_000_000;

    /**
     * Délai annoncé par `Retry-After`, en secondes ; `null` si l'en-tête est
     * absent ou illisible. Une date passée vaut `0`.
     */
    public static function parse(?string $header): ?int
    {
        if (null === $header) {
            return null;
        }

        $header = trim($header);

        if (1 === preg_match('/^\d+$/', $header)) {
            return (int) $header;
        }

        // Seule la forme IMF-fixdate de la RFC 9110 est lue : `strtotime()`
        // accepterait n'importe quoi, `-5` compris (un décalage horaire).
        $date = \DateTimeImmutable::createFromFormat('!D, d M Y H:i:s \G\M\T', $header, new \DateTimeZone('UTC'));

        return false === $date ? null : max(0, $date->getTimestamp() - time());
    }

    /**
     * Secondes restantes avant la fin de la fenêtre de quota annoncée par
     * `X-RateLimit-Reset` ; `null` si l'en-tête est absent ou illisible. Une
     * fenêtre déjà close vaut `0`.
     */
    public static function untilReset(?string $header): ?int
    {
        if (null === $header || 1 !== preg_match('/^\d+$/', trim($header))) {
            return null;
        }

        $value = (int) trim($header);

        return $value >= self::TIMESTAMP_THRESHOLD ? max(0, $value - time()) : $value;
    }

    /**
     * Le délai à respecter avant de réessayer : `Retry-After` s'il est
     * exploitable, sinon la fin de la fenêtre de quota.
     */
    public static function fromHeaders(?string $retryAfter, ?string $rateLimitReset): ?int
    {
        return self::parse($retryAfter) ?? self::untilReset($rateLimitReset);
    }
}
