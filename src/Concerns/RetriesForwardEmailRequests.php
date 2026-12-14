<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Concerns;

use Noneo\Sdk\ForwardEmail\Support\RetryAfter;
use Saloon\Enums\Method;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Rejeu d'un 429 ou d'un 5xx réellement reçu.
 *
 * Forward Email ne documente pas de quota général, mais joint à chaque réponse
 * `X-RateLimit-Limit`, `X-RateLimit-Remaining` et `X-RateLimit-Reset` (fin de
 * la fenêtre, en horodatage Unix) ; certains endpoints ont leur propre plafond
 * (10 téléchargements de journaux par jour). Le SDK ne bride pas son débit a
 * priori : sur un 429, il attend le délai annoncé — `Retry-After`, sinon la
 * fin de la fenêtre — puis rejoue. Pour un 5xx, il retombe sur un backoff
 * exponentiel.
 */
trait RetriesForwardEmailRequests
{
    /**
     * Nombre de *nouvelles* tentatives après l'échec initial : `3` signifie
     * quatre appels HTTP au pire, `0` désactive tout rejeu.
     */
    public const int DEFAULT_MAX_RETRIES = 3;

    private const float BASE_RETRY_DELAY = 0.5;

    private const float MAX_RETRY_DELAY = 8.0;

    private const float RETRY_JITTER = 0.25;

    /**
     * Au-delà de ce délai annoncé, en secondes, le 429 n'est pas rejoué : mieux
     * vaut rendre la main à l'appelant — qui lit le délai dans
     * `RateLimitException::retryAfter()` — que bloquer le process des
     * minutes, voire des heures (plafond journalier des journaux).
     */
    private const int MAX_RETRY_AFTER_DELAY = 60;

    /**
     * `PATCH` en est volontairement absent : la sémantique d'un patch partiel
     * n'est pas idempotente en général.
     */
    private const array IDEMPOTENT_METHODS = [Method::GET, Method::HEAD, Method::PUT, Method::DELETE];

    private int $maxRetries = self::DEFAULT_MAX_RETRIES;

    /**
     * @var (\Closure(float): void)|null
     */
    private ?\Closure $sleeper = null;

    /**
     * Nombre de tentatives déjà consommées, par requête. Une `WeakMap` plutôt
     * qu'un tableau indexé sur `spl_object_id` : PHP recycle ces identifiants
     * dès qu'un objet est libéré, si bien qu'une nouvelle requête pourrait
     * hériter du compteur d'une requête morte.
     *
     * @var \WeakMap<Request, int>|null
     */
    private ?\WeakMap $retryAttempts = null;

    public function useMaxRetries(int $maxRetries): static
    {
        $this->maxRetries = max(0, $maxRetries);

        return $this;
    }

    /**
     * Remplace l'attente réelle entre deux tentatives — pour les tests.
     *
     * @param \Closure(float): void $sleeper
     */
    public function useSleeper(\Closure $sleeper): static
    {
        $this->sleeper = $sleeper;

        return $this;
    }

    public function bootRetriesForwardEmailRequests(PendingRequest $pendingRequest): void
    {
        $pendingRequest->middleware()->onResponse(function (#[\SensitiveParameter] Response $response): Response {
            if (!$this->isRetryableFailure($response)) {
                return $response;
            }

            $request = $response->getRequest();
            $attempts = $this->retryAttempts()[$request] ?? 0;
            $delay = $this->retryDelay($response, $attempts);

            if ($attempts >= $this->maxRetries || null === $delay) {
                unset($this->retryAttempts()[$request]);

                return $response;
            }

            $this->retryAttempts()[$request] = $attempts + 1;

            $this->wait($delay);

            $retried = $response->getConnector()->send($request);

            unset($this->retryAttempts()[$request]);

            return $retried;
        });
    }

    /**
     * Combien attendre avant la tentative n° `$attempts + 1` ; `null` pour ne
     * pas rejouer.
     *
     * Le serveur a le dernier mot : un délai annoncé est honoré tel quel, ou
     * refusé s'il dépasse une minute. Sans annonce — le cas courant des 5xx —
     * on retombe sur un backoff exponentiel.
     */
    private function retryDelay(#[\SensitiveParameter] Response $response, int $attempts): ?float
    {
        $announced = null;

        if (429 === $response->status()) {
            $retryAfter = $response->header('Retry-After');
            $reset = $response->header('X-RateLimit-Reset');
            $announced = RetryAfter::fromHeaders(
                is_string($retryAfter) ? $retryAfter : null,
                is_string($reset) ? $reset : null,
            );
        }

        if (null !== $announced && $announced > self::MAX_RETRY_AFTER_DELAY) {
            return null;
        }

        if (null !== $announced && $announced > 0) {
            return (float) $announced;
        }

        $delay = min(self::BASE_RETRY_DELAY * 2 ** $attempts, self::MAX_RETRY_DELAY);

        // Jitter soustractif : il désynchronise les rafales de plusieurs
        // process sans jamais franchir le plafond par le haut.
        return round($delay * (1.0 - self::RETRY_JITTER * random_int(0, 1000) / 1000), 3);
    }

    private function wait(float $seconds): void
    {
        if ($seconds <= 0) {
            return;
        }

        if ($this->sleeper instanceof \Closure) {
            ($this->sleeper)($seconds);

            return;
        }

        usleep((int) round($seconds * 1_000_000));
    }

    /**
     * @return \WeakMap<Request, int>
     */
    private function retryAttempts(): \WeakMap
    {
        return $this->retryAttempts ??= new \WeakMap();
    }

    /**
     * Un 429 dit que la requête n'a pas été traitée : la rejouer est sûr, quelle
     * que soit la méthode. Un 5xx, lui, ne dit rien — un 502 de proxy laisse
     * entière la question de savoir si Forward Email a traité l'appel. On ne
     * rejoue alors que les méthodes qui supportent d'être répétées : rejouer un
     * `POST /v1/emails` enverrait l'e-mail une seconde fois.
     */
    private function isRetryableFailure(#[\SensitiveParameter] Response $response): bool
    {
        if (429 === $response->status()) {
            return true;
        }

        return $response->serverError()
            && in_array($response->getPendingRequest()->getMethod(), self::IDEMPOTENT_METHODS, true);
    }
}
