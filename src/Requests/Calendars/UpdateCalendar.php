<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Calendars;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Mettre à jour le calendrier — `PUT /v1/calendars/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateCalendar extends Request implements HasBody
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

    public function __construct(
        private readonly string $id,
        private readonly ?string $name = null,
        private readonly ?string $description = null,
        private readonly ?string $color = null,
        private readonly ?string $timezone = null,
        private readonly ?int $order = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/calendars/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'name' => $this->name,
            'description' => $this->description,
            'color' => $this->color,
            'timezone' => $this->timezone,
            'order' => $this->order,
        ]);
    }
}
