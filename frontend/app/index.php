<?php

declare(strict_types=1);

const BASE_PATH = __DIR__ . '/';
const VIEWS_PATH = BASE_PATH . 'views/';
const BLADE_CACHE_PATH = '/tmp/cache/';

(require_once BASE_PATH . 'config_slim/bootstrap.php')->run();
