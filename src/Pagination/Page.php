<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Pagination;

use Noneo\Sdk\ForwardEmail\Support\Cast;

/**
 * Une page d'une liste Forward Email : les éléments, et ce que les en-têtes de
 * la réponse disent de la pagination. Ce qui n'est pas fourni vaut `null`.
 *
 * Une page se parcourt et se compte comme un tableau :
 *
 * ```php
 * $page = Paginator::page($forwardEmail, fn () => $forwardEmail->aliases()->listAliases($domain, page: 2));
 *
 * foreach ($page as $alias) { … }
 * ```
 *
 * @template T
 *
 * @implements \IteratorAggregate<int, T>
 */
final readonly class Page implements \IteratorAggregate, \Countable
{
    /**
     * @param list<T>               $items
     * @param int|null              $pageCount   nombre total de pages (`X-Page-Count`)
     * @param int|null              $currentPage numéro de cette page, à partir de 1 (`X-Page-Current`)
     * @param int|null              $pageSize    nombre d'éléments de cette page (`X-Page-Size`)
     * @param int|null              $itemCount   nombre total d'éléments, toutes pages confondues (`X-Item-Count`)
     * @param array<string, string> $links       liens de navigation de l'en-tête `Link`, par relation (`next`, `prev`, `first`, `last`)
     */
    public function __construct(
        public array $items = [],
        public ?int $pageCount = null,
        public ?int $currentPage = null,
        public ?int $pageSize = null,
        public ?int $itemCount = null,
        public array $links = [],
    ) {
    }

    /**
     * Construit une page depuis ses éléments et les en-têtes de pagination de
     * la réponse.
     *
     * @template TItem
     *
     * @param list<TItem>           $items
     * @param array<string, string> $headers
     *
     * @return self<TItem>
     */
    public static function fromHeaders(array $items, array $headers): self
    {
        $normalized = array_change_key_case($headers, \CASE_LOWER);

        return new self(
            items: $items,
            pageCount: Cast::int($normalized['x-page-count'] ?? null),
            currentPage: Cast::int($normalized['x-page-current'] ?? null),
            pageSize: Cast::int($normalized['x-page-size'] ?? null),
            itemCount: Cast::int($normalized['x-item-count'] ?? null),
            links: self::parseLinks($normalized['link'] ?? null),
        );
    }

    /**
     * Une page suivante existe, d'après les en-têtes : la page courante n'est
     * pas la dernière annoncée, ou l'en-tête `Link` porte une relation
     * `next`.
     */
    public function hasMorePages(): bool
    {
        if (null !== $this->currentPage && null !== $this->pageCount) {
            return $this->currentPage < $this->pageCount;
        }

        return isset($this->links['next']);
    }

    /**
     * Les en-têtes ont renseigné la pagination. Sans eux — une réponse
     * simulée, un proxy qui les retire —, seule la taille de la page renseigne
     * sur la suite.
     */
    public function knowsPagination(): bool
    {
        return (null !== $this->currentPage && null !== $this->pageCount) || [] !== $this->links;
    }

    /**
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Lecture de l'en-tête `Link` :
     * `<https://…?page=3&limit=10>; rel="next", <https://…?page=1&limit=10>; rel="first"`.
     *
     * @return array<string, string>
     */
    private static function parseLinks(?string $header): array
    {
        if (null === $header || 0 === preg_match_all('/<([^>]*)>\s*;\s*rel="?([^";,]+)"?/', $header, $matches, \PREG_SET_ORDER)) {
            return [];
        }

        $links = [];

        foreach ($matches as $match) {
            foreach (preg_split('/\s+/', trim($match[2])) ?: [] as $relation) {
                $links[strtolower($relation)] = $match[1];
            }
        }

        return $links;
    }
}
