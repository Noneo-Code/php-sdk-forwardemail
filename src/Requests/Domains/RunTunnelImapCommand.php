<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Requests\Domains;

use Noneo\Sdk\ForwardEmail\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Exécuter une commande IMAP via Mail Server Tunnel — `POST /v1/domains/{domain_id}/tunnel/imap`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class RunTunnelImapCommand extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `ApiKeyAuth`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['ApiKeyAuth'];

    protected Method $method = Method::POST;

    /**
     * @param array<string, mixed>|null $args
     */
    public function __construct(
        private readonly string $domainId,
        private readonly string $command,
        private readonly string $username,
        #[\SensitiveParameter] private readonly string $password,
        private readonly ?array $args = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/v1/domains/'.rawurlencode($this->domainId).'/tunnel/imap';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'command' => $this->command,
            'username' => $this->username,
            'password' => $this->password,
            'args' => $this->args,
        ]);
    }
}
