<?php
declare(strict_types=1);

namespace TheMusicDev\Search\Test\TestCase;

use Cake\Core\Configure;
use Cake\TestSuite\TestCase;
use RuntimeException;
use TheMusicDev\Search\Index;
use TheMusicDev\Search\Model\Table\QueriesTable;
use TheMusicDev\Search\SourceInterface;

class IndexTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $source = new class implements SourceInterface {
            public function documents(): iterable
            {
                foreach (['body' => ['Buying drives', 'shingled recording'], 'title' => ['Shingled drives', '']] as $key => [$title, $text]) {
                    yield ['key' => $key, 'type' => 'Test', 'title' => $title, 'url' => "/$key", 'summary' => '', 'text' => $text];
                }
            }
        };
        Configure::write('Search.sources', [$source::class]);
        Configure::write('Search.path', TMP . 'tests/search-plugin');
    }

    public function testFindsTitleMatchesFirstAndForgivesTypos(): void
    {
        $index = new Index();
        $this->assertSame(2, $index->rebuild());

        $this->assertSame(['title', 'body'], array_column($index->search('shingled', 10), 'key'));
        $this->assertSame(['title', 'body'], array_column($index->search('shingeld', 10), 'key'));
        $this->assertSame([], $index->search('xylophone', 10));
        $this->assertSame('/body', $index->get('body')['url'] ?? null);
        $this->assertNull($index->get('nope'));
    }

    public function testAMissingIndexIsAnErrorNotAnEmptyAnswer(): void
    {
        Configure::write('Search.path', TMP . 'tests/search-never-built-' . bin2hex(random_bytes(4)));

        $this->expectException(RuntimeException::class);
        (new Index())->search('drive', 10);
    }

    public function testStoredWordsHoldNoAddressesOrSerialNumbers(): void
    {
        $this->assertSame('is [email] ok', QueriesTable::scrub('  Is someone@example.test  OK '));
        $this->assertSame('serial [number]', QueriesTable::scrub('serial WD-WCC4N1234567'));
        $this->assertSame('[number] [number]', QueriesTable::scrub('ZA1ABCDE 123456789'));
        $this->assertSame('8tb sas 7200rpm', QueriesTable::scrub('8TB SAS 7200rpm'));
        $this->assertSame(100, mb_strlen(QueriesTable::scrub(str_repeat('drive ', 40))));
    }
}
