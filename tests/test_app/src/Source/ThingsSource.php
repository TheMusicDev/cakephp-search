<?php
declare(strict_types=1);

namespace SearchTestApp\Source;

use TheMusicDev\Search\SourceInterface;

/**
 * A small source for the tests: two documents about drives.
 */
class ThingsSource implements SourceInterface
{
    /**
     * @inheritDoc
     */
    public function documents(): iterable
    {
        yield [
            'key' => 'shingled',
            'type' => 'Test',
            'title' => 'Shingled drives',
            'url' => 'http://localhost/things/shingled',
            'summary' => '',
            'text' => 'shingled recording',
        ];
        yield [
            'key' => 'resilvering',
            'type' => 'Test',
            'title' => 'Resilvering',
            'url' => 'http://localhost/things/resilvering',
            'summary' => '',
            'text' => 'writing sectors again',
        ];
    }
}
