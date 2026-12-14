<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Concerns;

use GuzzleHttp\RequestOptions;
use Noneo\Sdk\ForwardEmail\ForwardEmail;

/**
 * Invariants de transport du SDK :
 *
 * - **Pas de redirection suivie.** Une API JSON ne redirige pas ; suivre un 301
 *   rejouerait l'en-tête `Authorization` — clé d'API ou mot de passe d'alias —
 *   vers l'hôte annoncé par la réponse.
 * - **`Accept: application/json` sur chaque requête**, pour que les erreurs
 *   arrivent en JSON (`{"statusCode", "error", "message"}`) et non en page
 *   HTML.
 * - **User-Agent identifiant**, pour repérer nos appels.
 */
trait SecuresForwardEmailTransport
{
    /**
     * @return array<string, mixed>
     */
    protected function defaultConfig(): array
    {
        return [RequestOptions::ALLOW_REDIRECTS => false];
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json',
            'User-Agent' => 'noneo-sdk-forwardemail/'.ForwardEmail::VERSION,
        ];
    }
}
