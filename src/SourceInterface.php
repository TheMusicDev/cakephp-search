<?php
declare(strict_types=1);

namespace TheMusicDev\Search;

/**
 * Something to search. The app lists its sources in the `Search.sources` setting.
 */
interface SourceInterface
{
    /**
     * `key` is unique across all sources: lowercase letters, digits and hyphens.
     * `url` is where a result leads; `text` is searched and never shown.
     *
     * @return iterable<array{key: string, type: string, title: string, url: string, summary: string, text: string}>
     */
    public function documents(): iterable;
}
