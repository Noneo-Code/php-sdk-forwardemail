<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Logs;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Télécharger les journaux — `GET /v1/logs/download`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DownloadLogs extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?string $domain = null,
        private readonly ?string $q = null,
        private readonly ?string $bounceCategory = null,
        private readonly ?int $responseCode = null,
        private readonly ?string $alwaysSendEmail = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/logs/download';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'domain' => $this->domain,
            'q' => $this->q,
            'bounce_category' => $this->bounceCategory,
            'response_code' => $this->responseCode,
            'always_send_email' => $this->alwaysSendEmail,
        ]);
    }
}
