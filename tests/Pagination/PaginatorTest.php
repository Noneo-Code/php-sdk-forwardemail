<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Pagination;

use Noneo\Sdk\ForwardEmail\Dto\AliasDto;
use Noneo\Sdk\ForwardEmail\Pagination\Page;
use Noneo\Sdk\ForwardEmail\Pagination\Paginator;
use Noneo\Sdk\ForwardEmail\Testing\MockForwardEmail;
use PHPUnit\Framework\TestCase;

final class PaginatorTest extends TestCase
{
    public function testPageReadsThePaginationHeadersOfTheCall(): void
    {
        $mock = MockForwardEmail::create([
            'GET /v1/domains/example.com/aliases' => MockForwardEmail::json([['id' => 'a1'], ['id' => 'a2']], headers: [
                'X-Page-Count' => '3',
                'X-Page-Current' => '1',
                'X-Page-Size' => '2',
                'X-Item-Count' => '5',
                'Link' => '<https://api.forwardemail.net/v1/domains/example.com/aliases?page=2&limit=2>; rel="next", <https://api.forwardemail.net/v1/domains/example.com/aliases?page=3&limit=2>; rel="last"',
            ]),
        ]);
        $forwardEmail = $mock->forwardEmail();

        $page = Paginator::page($forwardEmail, fn () => $forwardEmail->aliases()->listAliases('example.com', page: 1, limit: 2));

        self::assertCount(2, $page);
        self::assertInstanceOf(AliasDto::class, $page->items[0]);
        self::assertSame(3, $page->pageCount);
        self::assertSame(1, $page->currentPage);
        self::assertSame(2, $page->pageSize);
        self::assertSame(5, $page->itemCount);
        self::assertSame('https://api.forwardemail.net/v1/domains/example.com/aliases?page=2&limit=2', $page->links['next']);
        self::assertArrayHasKey('last', $page->links);
        self::assertTrue($page->hasMorePages());
    }

    public function testPageNeverReusesTheHeadersOfAnEarlierCall(): void
    {
        $mock = MockForwardEmail::create([
            MockForwardEmail::json([['id' => 'a1']], headers: ['X-Page-Count' => '9', 'X-Page-Current' => '1']),
        ]);
        $forwardEmail = $mock->forwardEmail();
        $forwardEmail->aliases()->listAliases('example.com');

        $page = Paginator::page($forwardEmail, static fn (): array => ['sans appel']);

        self::assertNull($page->pageCount);
        self::assertFalse($page->knowsPagination());
    }

    public function testPagesWalksUntilTheLastAnnouncedPage(): void
    {
        $mock = MockForwardEmail::create([
            MockForwardEmail::json([['id' => 'a1'], ['id' => 'a2']], headers: ['X-Page-Count' => '2', 'X-Page-Current' => '1']),
            MockForwardEmail::json([['id' => 'a3']], headers: ['X-Page-Count' => '2', 'X-Page-Current' => '2']),
        ]);
        $forwardEmail = $mock->forwardEmail();

        $aliases = Paginator::pages(
            $forwardEmail,
            fn (int $page, int $limit) => $forwardEmail->aliases()->listAliases('example.com', page: $page, limit: $limit),
            limit: 2,
        );

        self::assertSame(['a1', 'a2', 'a3'], array_map(static fn (AliasDto $alias): ?string => $alias->id, iterator_to_array($aliases, false)));
        self::assertSame(['page' => 1, 'limit' => 2], $mock->requests()[0]->query);
        self::assertSame(['page' => 2, 'limit' => 2], $mock->requests()[1]->query);
    }

    /**
     * La documentation publique plafonne `limit` à 50, la spec à 100 : une
     * page plus courte que demandé n'est pas la dernière tant que les en-têtes
     * en annoncent d'autres.
     */
    public function testAPageShorterThanTheLimitIsNotTheLastWhenTheHeadersSaySo(): void
    {
        $calls = [];
        $mock = MockForwardEmail::create([
            MockForwardEmail::json([['id' => 'a1']], headers: ['X-Page-Count' => '2', 'X-Page-Current' => '1']),
            MockForwardEmail::json([['id' => 'a2']], headers: ['X-Page-Count' => '2', 'X-Page-Current' => '2']),
        ]);
        $forwardEmail = $mock->forwardEmail();

        $aliases = Paginator::pages($forwardEmail, function (int $page, int $limit) use ($forwardEmail, &$calls): array {
            $calls[] = $page;

            return $forwardEmail->aliases()->listAliases('example.com', page: $page, limit: $limit);
        }, limit: 100);

        self::assertCount(2, iterator_to_array($aliases, false));
        self::assertSame([1, 2], $calls);
    }

    public function testANextLinkIsEnoughToGoOn(): void
    {
        $mock = MockForwardEmail::create([
            MockForwardEmail::json([['id' => 'a1']], headers: ['Link' => '<https://api.forwardemail.net/v1/contacts?page=2>; rel="next"']),
            MockForwardEmail::json([['id' => 'a2']], headers: ['Link' => '<https://api.forwardemail.net/v1/contacts?page=1>; rel="prev"']),
        ]);
        $mailbox = $mock->forwardEmailAlias();

        $contacts = Paginator::pages($mailbox, fn (int $page, int $limit) => $mailbox->contacts()->listContacts(page: $page, limit: $limit));

        self::assertCount(2, iterator_to_array($contacts, false));
    }

    public function testWithoutHeadersItStopsOnAShortPage(): void
    {
        $calls = 0;
        $forwardEmail = MockForwardEmail::create()->forwardEmail();

        $items = Paginator::pages($forwardEmail, function (int $page, int $limit) use (&$calls): array {
            ++$calls;

            return array_slice(['a', 'b', 'c'], ($page - 1) * $limit, $limit);
        }, limit: 2);

        self::assertSame(['a', 'b', 'c'], iterator_to_array($items, false));
        self::assertSame(2, $calls);
    }

    public function testItStopsOnAnEmptyPageWhateverTheHeadersSay(): void
    {
        $mock = MockForwardEmail::create([
            MockForwardEmail::json([], headers: ['X-Page-Count' => '10', 'X-Page-Current' => '1']),
        ]);
        $forwardEmail = $mock->forwardEmail();

        $items = Paginator::pages($forwardEmail, fn (int $page, int $limit) => $forwardEmail->domains()->listDomains(page: (string) $page, limit: (string) $limit));

        self::assertSame([], iterator_to_array($items, false));
        self::assertCount(1, $mock->requests());
    }

    public function testNothingIsFetchedBeforeIteration(): void
    {
        $calls = 0;
        Paginator::pages(MockForwardEmail::create()->forwardEmail(), function () use (&$calls): array {
            ++$calls;

            return [];
        });

        self::assertSame(0, $calls);
    }

    public function testARejectedLimitNeverReachesTheApi(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        iterator_to_array(Paginator::pages(MockForwardEmail::create()->forwardEmail(), static fn (): array => [], limit: 0));
    }

    public function testAPageIsIterableAndCountable(): void
    {
        $page = new Page(['a', 'b']);

        self::assertCount(2, $page);
        self::assertSame(['a', 'b'], iterator_to_array($page));
        self::assertFalse($page->hasMorePages());
        self::assertFalse($page->knowsPagination());
    }

    public function testAPageIsBuiltFromHeadersWhateverTheirCase(): void
    {
        $page = Page::fromHeaders(['a'], ['x-page-count' => '2', 'X-PAGE-CURRENT' => '2', 'x-item-count' => 'beaucoup']);

        self::assertSame(2, $page->pageCount);
        self::assertSame(2, $page->currentPage);
        self::assertNull($page->itemCount);
        self::assertFalse($page->hasMorePages());
        self::assertTrue($page->knowsPagination());
    }
}
