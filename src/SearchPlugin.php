<?php
declare(strict_types=1);

namespace TheMusicDev\Search;

use Cake\Core\BasePlugin;

/**
 * Site search with a log of what was searched for.
 */
class SearchPlugin extends BasePlugin
{
    // Loading the plugin gives the site its /search page.
    protected bool $routesEnabled = true;
}
