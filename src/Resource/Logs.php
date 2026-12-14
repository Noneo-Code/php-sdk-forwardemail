<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Logs\DownloadLogs;

/**
 * Section « Logs » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Logs
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Télécharger les journaux.
     *
     * `GET /v1/logs/download`
     *
     * Authentification : clé d'API.
     *
     * @param string|null $domain          Filtrer les journaux par nom de domaine complet (« FQDN »)
     * @param string|null $q               Recherchez les journaux par e-mail, domaine, alias, adresse IP ou date (format M/A, M/J/AA, M-J, M-J-AA ou M.J.AA)
     * @param string|null $bounceCategory  Recherchez les journaux par catégorie de rebond spécifique (par exemple, « liste de blocage »)
     * @param int|null    $responseCode    Rechercher les journaux par un code de réponse d'erreur spécifique (par exemple 421 ou 550)
     * @param string|null $alwaysSendEmail Si cette option est activée (valeur `true` ou `1`), un courriel sera systématiquement envoyé, même en l'absence de journaux (valeurs : true, false, 1, 0)
     *
     * @return array<array-key, mixed>
     */
    public function downloadLogs(
        ?string $domain = null,
        ?string $q = null,
        ?string $bounceCategory = null,
        ?int $responseCode = null,
        ?string $alwaysSendEmail = null,
    ): array {
        $response = $this->connector->send(new DownloadLogs(
            domain: $domain,
            q: $q,
            bounceCategory: $bounceCategory,
            responseCode: $responseCode,
            alwaysSendEmail: $alwaysSendEmail,
        ));

        return ResponseDecoder::object($response);
    }
}
