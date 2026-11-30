<?php
declare(strict_types=1);

namespace TheMusicDev\Search;

use Cake\Core\Configure;
use CmsIg\Seal\Adapter\Loupe\LoupeAdapter;
use CmsIg\Seal\Adapter\Loupe\LoupeHelper;
use CmsIg\Seal\Engine;
use CmsIg\Seal\Schema\Field\IdentifierField;
use CmsIg\Seal\Schema\Field\TextField;
use CmsIg\Seal\Schema\Index as SchemaIndex;
use CmsIg\Seal\Schema\Schema;
use CmsIg\Seal\Search\Condition\Condition;
use Loupe\Loupe\LoupeFactory;
use RuntimeException;

/**
 * The search index: SQLite files in the `Search.path` folder, rebuilt from the sources.
 */
class Index
{
    private const NAME = 'site';

    private Engine $engine;

    /**
     * Reads `Search.path` now, so set it first.
     */
    public function __construct()
    {
        // Field order is ranking order: a match in the title counts for more.
        $schema = new Schema([self::NAME => new SchemaIndex(self::NAME, [
            'key' => new IdentifierField('key'),
            'title' => new TextField('title'),
            'summary' => new TextField('summary'),
            'text' => new TextField('text'),
            'type' => new TextField('type', searchable: false),
            'url' => new TextField('url', searchable: false),
        ])]);
        $helper = new LoupeHelper(new LoupeFactory(), (string)Configure::read('Search.path'));
        $this->engine = new Engine(new LoupeAdapter($helper), $schema);
    }

    /**
     * @return int How many documents were indexed.
     */
    public function rebuild(): int
    {
        $documents = [];
        foreach ((array)Configure::read('Search.sources') as $class) {
            $source = new $class();
            if (!$source instanceof SourceInterface) {
                throw new RuntimeException("$class is not a search source.");
            }
            foreach ($source->documents() as $document) {
                $documents[$document['key']] = $document;
            }
        }

        // ponytail: searches fail for the moment between drop and save. Build beside and
        // swap folders if a rebuild ever takes more than a second or so.
        $this->engine->dropSchema();
        $this->engine->createSchema();
        $this->engine->bulk(self::NAME, array_values($documents), []);

        return count($documents);
    }

    /**
     * Best matches first.
     *
     * @param string $words What was typed.
     * @param int $limit How many at most.
     * @return list<array<string, mixed>>
     */
    public function search(string $words, int $limit): array
    {
        $this->mustExist();
        $result = $this->engine->createSearchBuilder(self::NAME)
            ->addFilter(Condition::search($words))
            ->limit($limit)
            ->getResult();

        return iterator_to_array($result, false);
    }

    /**
     * @param string $key Document key.
     * @return array<string, mixed>|null
     */
    public function get(string $key): ?array
    {
        $this->mustExist();
        $result = $this->engine->createSearchBuilder(self::NAME)
            ->addFilter(Condition::identifier($key))
            ->limit(1)
            ->getResult();

        return iterator_to_array($result, false)[0] ?? null;
    }

    /**
     * Searching a missing index would quietly create an empty one.
     *
     * @return void
     */
    private function mustExist(): void
    {
        if (!$this->engine->existIndex(self::NAME)) {
            throw new RuntimeException('No search index: run `bin/cake search index`.');
        }
    }
}
