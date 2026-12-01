<?php

declare(strict_types=1);

/**
 * PHPBench loads this file in every benchmark process. The contender named by `CONTENDER` brings its own vendor
 * directory; its autoloader is registered last, so its versions of shared packages take precedence.
 */
require __DIR__ . '/vendor/autoload.php';

$contender = \getenv('CONTENDER');
if (\is_string($contender) && $contender !== '') {
    $autoload = __DIR__ . "/contenders/{$contender}/vendor/autoload.php";
    \is_file($autoload) or throw new \RuntimeException("Run `composer install -d contenders/{$contender}` first.");
    require $autoload;
}
