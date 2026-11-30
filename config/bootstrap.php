<?php
declare(strict_types=1);

use Cake\Core\Configure;

$defaults = require __DIR__ . DIRECTORY_SEPARATOR . 'app_default.php';
Configure::write('Search', (array)Configure::read('Search') + $defaults['Search']);
