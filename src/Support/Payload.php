<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Support;

/**
 * Mise en forme des paramètres avant envoi. Un argument laissé à `null` n'est
 * pas transmis : Forward Email conserve alors la valeur en place.
 *
 * @internal
 */
final class Payload
{
    /**
     * Horodatages envoyés en ISO 8601, en UTC, à la seconde.
     */
    private const string DATE_FORMAT = 'Y-m-d\TH:i:s\Z';

    /**
     * `http_build_query()` rendrait `true` en `1` et `false` en `0` ; les
     * booléens partent ici en toutes lettres (`is_unread=true`).
     *
     * @param array<string, mixed> $parameters
     *
     * @return array<string, mixed>
     */
    public static function query(array $parameters): array
    {
        $query = [];

        foreach ($parameters as $name => $value) {
            if (null === $value) {
                continue;
            }

            $query[$name] = match (true) {
                is_array($value) => array_map(self::spell(...), $value),
                default => self::spell($value),
            };
        }

        return $query;
    }

    /**
     * Les champs nommés l'emportent sur `$additional` : un champ documenté
     * passé en argument ne peut pas être écrasé par mégarde.
     *
     * Dans un objet imbriqué (`settings`, `args`…), construit à la main par
     * l'appelant, un `null` est en revanche envoyé tel quel :
     * `['mail' => ['archive_folder' => null]]` y veut dire « aucun dossier
     * d'archive ».
     *
     * @param array<string, mixed> $fields
     * @param array<string, mixed> $additional
     *
     * @return array<string, mixed>
     */
    public static function body(array $fields, array $additional = []): array
    {
        $body = self::normalize($additional);

        foreach ($fields as $name => $value) {
            if (null === $value) {
                continue;
            }

            unset($body[$name]);
            $body[$name] = self::normalize($value);
        }

        return $body;
    }

    /**
     * @return ($value is array<string, mixed> ? array<string, mixed> : mixed)
     */
    private static function normalize(mixed $value): mixed
    {
        return match (true) {
            $value instanceof \DateTimeInterface => self::formatDate($value),
            is_array($value) => array_map(self::normalize(...), $value),
            default => $value,
        };
    }

    private static function formatDate(\DateTimeInterface $date): string
    {
        return \DateTimeImmutable::createFromInterface($date)
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format(self::DATE_FORMAT);
    }

    private static function spell(mixed $value): mixed
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            $value instanceof \DateTimeInterface => self::formatDate($value),
            default => $value,
        };
    }
}
