<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Messages;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Message de mise à jour — `PUT /v1/messages/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateMessage extends Request implements HasBody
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
     * @param list<string>|null        $flags
     * @param list<string>|null        $flagsAdd
     * @param list<string>|null        $flagsRemove
     * @param string|list<string>|null $labels
     * @param list<string>|null        $labelsAdd
     * @param list<string>|null        $labelsRemove
     */
    public function __construct(
        private readonly string $id,
        private readonly ?array $flags = null,
        private readonly ?array $flagsAdd = null,
        private readonly ?array $flagsRemove = null,
        private readonly string|array|null $labels = null,
        private readonly ?array $labelsAdd = null,
        private readonly ?array $labelsRemove = null,
        private readonly ?string $folder = null,
        private readonly ?bool $eml = null,
        private readonly ?bool $lightweight = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/messages/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'eml' => $this->eml,
            'lightweight' => $this->lightweight,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'flags' => $this->flags,
            'flags_add' => $this->flagsAdd,
            'flags_remove' => $this->flagsRemove,
            'labels' => $this->labels,
            'labels_add' => $this->labelsAdd,
            'labels_remove' => $this->labelsRemove,
            'folder' => $this->folder,
        ]);
    }
}
