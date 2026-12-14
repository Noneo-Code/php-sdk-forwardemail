<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\SieveScripts;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mise à jour du script Sieve — `PUT /v1/domains/{domain_id}/aliases/{alias_id}/sieve/{script_id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateSieveScript extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        private readonly string $scriptId,
        private readonly ?string $content = null,
        private readonly ?string $description = null,
        private readonly ?bool $activate = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/aliases/'.rawurlencode($this->aliasId).'/sieve/'.rawurlencode($this->scriptId);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'content' => $this->content,
            'description' => $this->description,
            'activate' => $this->activate,
        ]);
    }
}
