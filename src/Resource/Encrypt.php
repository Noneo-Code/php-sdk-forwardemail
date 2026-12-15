<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Resource;

use Noneo\Sdk\ForwardEmail\Http\Connector\ForwardEmailConnector;
use Noneo\Sdk\ForwardEmail\Http\Connector\ResponseDecoder;
use Noneo\Sdk\ForwardEmail\Requests\Encrypt\EncryptRecord;

/**
 * Section « Encrypt » de l'API Forward Email.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Encrypt
{
    /**
     * @internal
     */
    public function __construct(private readonly ForwardEmailConnector $connector)
    {
    }

    /**
     * Chiffrer l'enregistrement TXT.
     *
     * `POST /v1/encrypt`
     *
     * Authentification : clé d'API.
     *
     * @param string|null $input Tout enregistrement TXT valide de transfert d'e-mail en texte brut
     *
     * @return array<array-key, mixed>
     */
    public function encryptRecord(?string $input = null): array
    {
        $response = $this->connector->send(new EncryptRecord(input: $input));

        return ResponseDecoder::object($response);
    }
}
