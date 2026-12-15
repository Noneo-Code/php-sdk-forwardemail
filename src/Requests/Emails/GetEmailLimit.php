<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Emails;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Limite d'envoi d'e-mails SMTP sortants — `GET /v1/emails/limit`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetEmailLimit extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/v1/emails/limit';
    }
}
