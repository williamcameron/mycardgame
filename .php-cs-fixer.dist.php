<?php

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setRules([
        '@PSR12' => true,
        'concat_space' => ['spacing' => 'one'],
        'ordered_imports' => true,
    ])
    ->setFinder(
        (new Finder())->in([__DIR__ . '/src', __DIR__ . '/tests']),
    )
    ->setUsingCache(false);
