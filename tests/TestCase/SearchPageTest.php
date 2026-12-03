<?php
declare(strict_types=1);

namespace TheMusicDev\Search\Test\TestCase;

use Cake\Core\Configure;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use SearchTestApp\Source\ThingsSource;
use TheMusicDev\Search\Index;
use TheMusicDev\Search\Model\Table\QueriesTable;

/**
 * The search page and the step-through, on the plugin's own small source. Standalone this runs on the tiny
 * tests/test_app; in the host it runs on the host's routes, so it must not lean on anything host-specific.
 */
class SearchPageTest extends TestCase
{
    use IntegrationTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        Configure::write('Search.sources', [ThingsSource::class]);
        Configure::write('Search.path', TMP . 'tests' . DS . 'tmd-search-page');
        $this->queries()->deleteAll([]);
        (new Index())->rebuild();
    }

    public function testSearchShowsResultsAndRecordsTheSearch(): void
    {
        $this->get('/search?q=resilvering');
        $this->assertResponseOk();
        $this->assertResponseContains('Resilvering');
        $this->assertHeaderContains('X-Robots-Tag', 'noindex');
        $this->assertHeader('Referrer-Policy', 'origin');
        $row = $this->row() ?? self::fail('The search was not recorded.');
        $this->assertArrayHasKey('words', $row);
        $this->assertSame('resilvering', $row['words']);
        $this->assertSame(1, $row['results']);

        $this->get('/search/go/' . $row['id'] . '/shingled');
        $this->assertRedirect('http://localhost/things/shingled');
        $rowAfter = $this->row() ?? self::fail('The search disappeared.');
        $this->assertArrayHasKey('clicked', $rowAfter);
        $this->assertSame('http://localhost/things/shingled', $rowAfter['clicked']);
    }

    public function testAnEmptySearchIsNotRecordedAndAnUnknownResultIsNotFound(): void
    {
        $this->get('/search');
        $this->assertResponseOk();
        $this->assertNull($this->row());

        $this->get('/search/go/1/nothing-here');
        $this->assertResponseCode(404);
    }

    /**
     * @return \TheMusicDev\Search\Model\Table\QueriesTable
     */
    private function queries(): QueriesTable
    {
        /** @var \TheMusicDev\Search\Model\Table\QueriesTable $table */
        $table = $this->fetchTable('TheMusicDev/Search.Queries');

        return $table;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function row(): ?array
    {
        $row = $this->queries()->find()->first();
        if ($row === null) {
            return null;
        }

        return $row->toArray();
    }
}
