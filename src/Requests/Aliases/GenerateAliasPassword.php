<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Aliases;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Générer un alias de mot de passe — `POST /v1/domains/{domain_id}/aliases/{alias_id}/generate-password`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GenerateAliasPassword extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : aucune.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = [];

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $domainId,
        private readonly string $aliasId,
        #[\SensitiveParameter] private readonly ?string $newPassword = null,
        #[\SensitiveParameter] private readonly ?string $password = null,
        private readonly ?bool $isOverride = null,
        private readonly ?string $emailedInstructions = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/aliases/'.rawurlencode($this->aliasId).'/generate-password';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'new_password' => $this->newPassword,
            'password' => $this->password,
            'is_override' => $this->isOverride,
            'emailed_instructions' => $this->emailedInstructions,
        ]);
    }
}
