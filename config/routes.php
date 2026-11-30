<?php
declare(strict_types=1);

use Cake\Core\Configure;
use Cake\Routing\RouteBuilder;

return static function (RouteBuilder $routes): void {
    $routes->plugin('TheMusicDev/Search', ['path' => '/search'], static function (RouteBuilder $builder): void {
        $middleware = (array)Configure::read('Search.routeMiddleware');
        if ($middleware !== []) {
            $builder->applyMiddleware(...$middleware);
        }
        $builder->connect('/', ['controller' => 'Search', 'action' => 'index'], ['_name' => 'search.index']);
        $builder->connect('/go/{id}/{key}', ['controller' => 'Search', 'action' => 'go'], ['_name' => 'search.go'])
            ->setPatterns(['id' => '[0-9]+', 'key' => '[a-z0-9-]+'])
            ->setPass(['id', 'key']);
    });
};
