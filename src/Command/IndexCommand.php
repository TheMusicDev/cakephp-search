<?php
declare(strict_types=1);

namespace TheMusicDev\Search\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use TheMusicDev\Search\Index;

/**
 * `bin/cake search index`
 */
class IndexCommand extends Command
{
    /**
     * @return string
     */
    public static function defaultName(): string
    {
        return 'search index';
    }

    /**
     * @return string
     */
    public static function getDescription(): string
    {
        return 'Rebuild the search index from the sources.';
    }

    /**
     * @param \Cake\Console\Arguments $args Arguments.
     * @param \Cake\Console\ConsoleIo $io Console IO.
     * @return int
     */
    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $io->success(sprintf('Indexed %d documents.', (new Index())->rebuild()));

        return static::CODE_SUCCESS;
    }
}
