<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Exception;

use Saloon\Http\Response;

/**
 * Racine de toutes les erreurs du SDK : `catch (ForwardEmailException)` couvre
 * les réponses en échec, les pannes réseau, les corps inexploitables et les
 * appels refusés avant envoi faute de la bonne authentification.
 *
 * L'exception ne retient **aucune** référence à l'objet `Response` de Saloon :
 * depuis lui on remonte à la requête, donc à ses en-têtes, donc au
 * `Authorization: Basic …` qui porte la clé d'API ou le mot de passe de
 * l'alias. Un `Sentry::captureException()`, un `print_r()` ou une simple trace
 * suffiraient alors à les journaliser. Seules les données de diagnostic sont
 * recopiées : statut, en-têtes de réponse filtrés, corps tronqué et champs
 * décodés.
 */
abstract class ForwardEmailException extends \RuntimeException
{
    /**
     * Un 502 rendu par un proxy en amont porte une page HTML qui peut peser
     * des centaines de kilooctets : conservée telle quelle, elle transiterait
     * dans chaque log et chaque événement Sentry.
     */
    protected const int MAX_BODY_LENGTH = 2_000;

    private const int MAX_MESSAGE_LENGTH = 500;

    /**
     * Champ du corps d'erreur qui porte le texte plutôt qu'un détail
     * structuré : il alimente le message, pas details().
     */
    private const string TEXT_KEY = 'message';

    /**
     * Allowlist et non denylist : les en-têtes utiles au diagnostic sont
     * connus et peu nombreux, alors qu'un en-tête inattendu peut porter un
     * secret — `Set-Cookie` au premier chef. Comparaison insensible à la
     * casse ; la clé restituée est celle listée ici.
     *
     * @var list<string>
     */
    private const array DIAGNOSTIC_HEADERS = [
        'Retry-After',
        'Content-Type',
        'Date',
        'Location',
        'X-Request-Id',
        'X-RateLimit-Limit',
        'X-RateLimit-Remaining',
        'X-RateLimit-Reset',
    ];

    /**
     * @param array<string, mixed>  $details
     * @param array<string, string> $responseHeaders
     */
    final public function __construct(
        string $error,
        int $status,
        private readonly array $details = [],
        private readonly array $responseHeaders = [],
        private readonly string $responseBody = '',
    ) {
        parent::__construct($error, $status);
    }

    /**
     * `$response` est marquée sensible : elle donne accès à la requête signée.
     * L'attribut retire cette frame des arguments de trace quand l'hôte les
     * conserve.
     *
     * @internal factory du SDK — le consommateur reçoit l'exception, il ne la
     *     construit pas
     */
    public static function fromResponse(#[\SensitiveParameter] Response $response): ?self
    {
        $status = $response->status();
        $body = self::decodeBody($response);
        $arguments = [
            self::truncate(self::extractError($body, $response), self::MAX_MESSAGE_LENGTH),
            $status,
            self::extractDetails($body),
            self::extractHeaders($response),
            self::truncate($response->body(), self::MAX_BODY_LENGTH),
        ];

        return match (true) {
            400 === $status => new BadRequestException(...$arguments),
            401 === $status => new UnauthorizedException(...$arguments),
            403 === $status => new ForbiddenException(...$arguments),
            404 === $status => new NotFoundException(...$arguments),
            409 === $status => new ConflictException(...$arguments),
            429 === $status => new RateLimitException(...$arguments),
            $status >= 500 => new ServerException(...$arguments),
            $status >= 400 => new ClientException(...$arguments),
            $status >= 300 => new RedirectException(...$arguments),
            default => null,
        };
    }

    /**
     * Copie de l'exception, dont la trace part de l'appelant. Une exception
     * levée au cœur de Saloon porte dans sa trace des frames dont les
     * arguments — `PendingRequest`, `Response` — mènent à l'en-tête
     * `Authorization` : le connecteur la remplace par cette copie, qu'il lève
     * depuis sa propre frame, où la requête est marquée sensible.
     *
     * @internal
     */
    public function detached(): static
    {
        return new static($this->getMessage(), $this->getCode(), $this->details, $this->responseHeaders, $this->responseBody);
    }

    /**
     * Statut HTTP de la réponse en échec ; `0` quand aucune réponse n'a été
     * obtenue. Également porté par `getCode()`.
     */
    public function status(): int
    {
        return $this->getCode();
    }

    /**
     * Champs structurés du corps d'erreur, hors texte du message. Forward
     * Email répond `{"statusCode": 404, "error": "Not Found", "message": "…"}` :
     * `details()` vaut alors `['statusCode' => 404, 'error' => 'Not Found']`.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return $this->details;
    }

    /**
     * En-têtes de réponse retenus pour le diagnostic.
     *
     * @return array<string, string>
     */
    public function responseHeaders(): array
    {
        return $this->responseHeaders;
    }

    /**
     * Corps brut de la réponse, tronqué.
     */
    public function responseBody(): string
    {
        return $this->responseBody;
    }

    /**
     * `mb_strcut` plutôt que `substr` : la coupe tombe sur une frontière de
     * caractère, si bien qu'un corps UTF-8 tronqué reste encodable en JSON.
     */
    protected static function truncate(string $value, int $maxLength): string
    {
        if (strlen($value) <= $maxLength) {
            return $value;
        }

        return mb_strcut($value, 0, $maxLength, 'UTF-8');
    }

    /**
     * Forward Email répond en JSON, mais un proxy en amont rend volontiers une
     * page HTML : un corps qui n'est pas un objet JSON n'est pas une erreur de
     * décodage, c'est un message.
     *
     * @return array<array-key, mixed>
     */
    private static function decodeBody(#[\SensitiveParameter] Response $response): array
    {
        try {
            $decoded = json_decode($response->body(), true, flags: \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<array-key, mixed> $body
     */
    private static function extractError(array $body, #[\SensitiveParameter] Response $response): string
    {
        $message = $body[self::TEXT_KEY] ?? null;

        if (is_string($message) && '' !== $message) {
            return $message;
        }

        return $response->body();
    }

    /**
     * @param array<array-key, mixed> $body
     *
     * @return array<string, mixed>
     */
    private static function extractDetails(array $body): array
    {
        $details = [];

        foreach ($body as $key => $value) {
            if (is_string($key) && self::TEXT_KEY !== $key) {
                $details[$key] = $value;
            }
        }

        return $details;
    }

    /**
     * @return array<string, string>
     */
    private static function extractHeaders(#[\SensitiveParameter] Response $response): array
    {
        $received = [];

        foreach ($response->headers()->all() as $name => $value) {
            $received[strtolower((string) $name)] = self::stringifyHeader($value);
        }

        $headers = [];

        foreach (self::DIAGNOSTIC_HEADERS as $name) {
            $value = $received[strtolower($name)] ?? null;

            if (null !== $value) {
                $headers[$name] = self::truncate($value, self::MAX_MESSAGE_LENGTH);
            }
        }

        return $headers;
    }

    /**
     * PSR-7 autorise plusieurs valeurs pour un même en-tête ; tout ce qui
     * n'est pas représentable en texte est écarté.
     */
    private static function stringifyHeader(mixed $value): string
    {
        if (is_array($value)) {
            return implode(', ', array_map(self::stringifyHeader(...), $value));
        }

        return is_scalar($value) ? (string) $value : '';
    }
}
