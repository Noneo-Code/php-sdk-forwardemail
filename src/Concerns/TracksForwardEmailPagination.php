<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Concerns;

use Saloon\Http\Response;

/**
 * Forward Email rend ses listes sous forme de tableau JSON nu, et dit où l'on
 * en est dans des en-têtes : `X-Page-Count`, `X-Page-Current`,
 * `X-Page-Size`, `X-Item-Count` et `Link`. Les méthodes générées ne rendent
 * que la liste ; le connecteur retient donc les en-têtes de pagination de la
 * dernière réponse, que lit {@see \Noneo\Sdk\ForwardEmail\Pagination\Paginator}.
 */
trait TracksForwardEmailPagination
{
    /**
     * @var list<string>
     */
    private const array PAGINATION_HEADERS = ['X-Page-Count', 'X-Page-Current', 'X-Page-Size', 'X-Item-Count', 'Link'];

    /**
     * @var array<string, string>
     */
    private array $pagination = [];

    /**
     * En-têtes de pagination de la dernière réponse reçue, sous leur nom
     * canonique ; vide si elle n'en portait pas.
     *
     * @return array<string, string>
     */
    public function pagination(): array
    {
        return $this->pagination;
    }

    public function forgetPagination(): void
    {
        $this->pagination = [];
    }

    private function rememberPagination(#[\SensitiveParameter] Response $response): void
    {
        $this->pagination = [];

        foreach (self::PAGINATION_HEADERS as $name) {
            $value = $response->headers()->get($name);

            if (is_array($value)) {
                $value = implode(', ', array_filter($value, is_string(...)));
            }

            if (is_string($value) && '' !== $value) {
                $this->pagination[$name] = $value;
            }
        }
    }
}
