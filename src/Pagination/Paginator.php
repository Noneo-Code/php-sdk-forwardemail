<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Pagination;

use Noneo\Sdk\ForwardEmail\ForwardEmail;

/**
 * Pagination des listes Forward Email, paginées par `page` et `limit`.
 *
 * Une méthode de liste rend un simple tableau d'éléments : c'est la forme du
 * corps de la réponse. Le nombre de pages et d'éléments, lui, arrive dans les
 * en-têtes ; `Paginator` les relit sur le client qui a fait l'appel.
 *
 * ```php
 * // Une page, avec ce que disent les en-têtes
 * $page = Paginator::page(
 *     $forwardEmail,
 *     fn () => $forwardEmail->aliases()->listAliases($domain, page: 1, limit: 50),
 * );
 * $page->itemCount; // nombre total d'alias du domaine
 *
 * // Toute la liste, page après page, au fil de l'itération
 * $aliases = Paginator::pages(
 *     $forwardEmail,
 *     fn (int $page, int $limit) => $forwardEmail->aliases()->listAliases($domain, page: $page, limit: $limit),
 * );
 * ```
 */
final class Paginator
{
    /**
     * Taille de page par défaut : le maximum que la documentation publique de
     * Forward Email garantit (la spec admet jusqu'à 100).
     */
    public const int DEFAULT_LIMIT = 50;

    /**
     * Appelle `$fetch` — une méthode de liste du client `$forwardEmail` — et
     * rend ses éléments avec les en-têtes de pagination de la réponse.
     *
     * @template T
     *
     * @param callable(): iterable<T> $fetch
     *
     * @return Page<T>
     */
    public static function page(ForwardEmail $forwardEmail, callable $fetch): Page
    {
        $connector = $forwardEmail->connector();
        $connector->forgetPagination();

        $items = [];

        foreach ($fetch() as $item) {
            $items[] = $item;
        }

        return Page::fromHeaders($items, $connector->pagination());
    }

    /**
     * Parcourt toute une liste, paresseusement : la page suivante n'est
     * demandée qu'une fois la précédente consommée. S'arrête à la dernière
     * page annoncée par les en-têtes ; sans eux, à la première page vide ou
     * incomplète.
     *
     * @template T
     *
     * @param callable(int $page, int $limit): iterable<T> $fetch
     *
     * @return \Generator<int, T>
     */
    public static function pages(ForwardEmail $forwardEmail, callable $fetch, int $limit = self::DEFAULT_LIMIT, int $firstPage = 1): \Generator
    {
        if ($limit < 1) {
            throw new \InvalidArgumentException('La taille de page doit être strictement positive.');
        }

        $page = max(1, $firstPage);

        do {
            $current = self::page($forwardEmail, static fn (): iterable => $fetch($page, $limit));

            foreach ($current->items as $item) {
                yield $item;
            }

            $more = $current->knowsPagination() ? $current->hasMorePages() : count($current) >= $limit;
            ++$page;
        } while ($more && [] !== $current->items);
    }
}
