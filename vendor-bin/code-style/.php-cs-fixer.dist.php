<?php

declare(strict_types=1);

// Lives next to the isolated php-cs-fixer install in vendor-bin/code-style/; source paths reach the project root via ../../.
require_once __DIR__ . '/vendor/autoload.php';

$root = __DIR__ . '/../..';

$builder = \Spiral\CodeStyle\Builder::create()
    ->include($root . '/src')
    ->include($root . '/bootstrap.php')
    ->include($root . '/bin/report')
    ->include($root . '/bin/run')
    ->include($root . '/bin/seed')
    ->include($root . '/bin/verify')
    ->include(__FILE__);

// Each contender has its own vendor/; only its src/ and bench/ are formatted.
foreach ([...\glob($root . '/contenders/*/src'), ...\glob($root . '/contenders/*/bench')] as $dir) {
    $builder->include($dir);
}

return $builder
    ->cache($root . '/runtime/php-cs-fixer.cache')
    ->allowRisky(false)
    ->build();
