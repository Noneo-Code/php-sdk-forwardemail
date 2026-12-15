<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\AliasSieveScripts;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Créer un script Sieve (authentification par alias) — `POST /v1/sieve-scripts`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateSieveScript extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $name,
        private readonly string $content,
        private readonly ?string $description = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/sieve-scripts';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'name' => $this->name,
            'content' => $this->content,
            'description' => $this->description,
        ]);
    }
}
