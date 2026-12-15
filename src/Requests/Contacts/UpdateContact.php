<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Contacts;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mettre à jour les coordonnées — `PUT /v1/contacts/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateContact extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `AliasAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['AliasAuth'];

    protected Method $method = Method::PUT;

    /**
     * @param list<array<string, mixed>>|null $emails
     * @param list<array<string, mixed>>|null $phoneNumbers
     * @param list<array<string, mixed>>|null $phones
     * @param list<array<string, mixed>>|null $addresses
     */
    public function __construct(
        private readonly string $id,
        private readonly ?string $content = null,
        private readonly ?string $fullName = null,
        private readonly ?array $emails = null,
        private readonly ?array $phoneNumbers = null,
        private readonly ?array $phones = null,
        private readonly ?array $addresses = null,
        private readonly ?bool $isGroup = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/contacts/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'content' => $this->content,
            'full_name' => $this->fullName,
            'emails' => $this->emails,
            'phone_numbers' => $this->phoneNumbers,
            'phones' => $this->phones,
            'addresses' => $this->addresses,
            'is_group' => $this->isGroup,
        ]);
    }
}
