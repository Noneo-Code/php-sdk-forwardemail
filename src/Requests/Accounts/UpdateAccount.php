<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Accounts;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mettre à jour le compte — `PUT /v1/account`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateAccount extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth` ou `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth', 'AliasAuth'];

    protected Method $method = Method::PUT;

    /**
     * @param array<string, mixed>|null $settings
     */
    public function __construct(
        private readonly ?array $settings = null,
        private readonly ?string $displayName = null,
        private readonly ?string $locale = null,
        private readonly ?string $email = null,
        private readonly ?string $avatarUrl = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/account';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'settings' => $this->settings,
            'display_name' => $this->displayName,
            'locale' => $this->locale,
            'email' => $this->email,
            'avatar_url' => $this->avatarUrl,
        ]);
    }
}
