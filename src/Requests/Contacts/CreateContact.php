<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Contacts;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Créer un contact — `POST /v1/contacts`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateContact extends Request implements HasBody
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

    /**
     * @param list<array<string, mixed>>|null $emails
     * @param list<array<string, mixed>>|null $phoneNumbers
     * @param list<array<string, mixed>>|null $phones
     * @param list<array<string, mixed>>|null $addresses
     */
    public function __construct(
        private readonly ?string $content = null,
        private readonly ?string $fullName = null,
        private readonly ?string $contactId = null,
        private readonly ?string $uid = null,
        private readonly ?array $emails = null,
        private readonly ?array $phoneNumbers = null,
        private readonly ?array $phones = null,
        private readonly ?array $addresses = null,
        private readonly ?bool $isGroup = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/contacts';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'content' => $this->content,
            'full_name' => $this->fullName,
            'contact_id' => $this->contactId,
            'uid' => $this->uid,
            'emails' => $this->emails,
            'phone_numbers' => $this->phoneNumbers,
            'phones' => $this->phones,
            'addresses' => $this->addresses,
            'is_group' => $this->isGroup,
        ]);
    }
}
