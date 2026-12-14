<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Http\Connector;

use Noneo\Sdk\ForwardEmail\Exception\UnexpectedResponseException;
use Saloon\Http\Response;

/**
 * Passage d'une réponse Saloon aux types PHP que rendent les ressources.
 *
 * @internal
 */
final class ResponseDecoder
{
    /**
     * Corps attendu sous forme d'objet ou de tableau JSON. Un corps vide vaut
     * un objet vide.
     *
     * @return array<array-key, mixed>
     */
    public static function object(#[\SensitiveParameter] Response $response): array
    {
        $body = $response->body();

        if ('' === trim($body)) {
            return [];
        }

        try {
            $decoded = json_decode($body, true, flags: \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw UnexpectedResponseException::forBody('La réponse Forward Email n\'est pas du JSON valide.', $response->status(), $body);
        }

        if (!is_array($decoded)) {
            throw UnexpectedResponseException::forBody('La réponse Forward Email devait être un objet ou un tableau JSON.', $response->status(), $body);
        }

        return $decoded;
    }

    /**
     * Liste d'objets — la forme de toutes les listes Forward Email, la
     * pagination passant par les en-têtes ; tout élément qui n'est pas un
     * objet est écarté.
     *
     * @return list<array<array-key, mixed>>
     */
    public static function items(#[\SensitiveParameter] Response $response): array
    {
        $decoded = self::object($response);

        if (!array_is_list($decoded)) {
            throw UnexpectedResponseException::forBody('La réponse Forward Email devait être une liste.', $response->status(), $response->body());
        }

        return array_values(array_filter($decoded, is_array(...)));
    }

    /**
     * Corps dont la spec ne décrit pas la forme, ou décrit plusieurs formes
     * (JSON ou `message/rfc822` selon un paramètre) : la valeur JSON telle
     * quelle, ou le texte brut si ce n'est pas du JSON.
     */
    public static function value(#[\SensitiveParameter] Response $response): mixed
    {
        $body = $response->body();

        if ('' === trim($body)) {
            return null;
        }

        try {
            return json_decode($body, true, flags: \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return $body;
        }
    }

    public static function text(#[\SensitiveParameter] Response $response): string
    {
        return $response->body();
    }
}
