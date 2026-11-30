<?php
return [
    'Search' => [
        // Folder for the index files. The web server and the command line both use it.
        'path' => TMP . 'search',
        // Class names implementing TheMusicDev\Search\SourceInterface.
        'sources' => [],
        // Route middleware for the search pages, such as a rate limit.
        'routeMiddleware' => [],
        'limit' => 20,
    ],
];
