<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\SetList;
use Rector\Symfony\Set\SymfonySetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withSets([
        SetList::PHP_84,             // modernize to PHP 8.4 syntax
        SetList::DEAD_CODE,          // remove dead code
        SetList::TYPE_DECLARATION,   // complete missing type declarations
        SymfonySetList::SYMFONY_74,  // Symfony 7.4 patterns
    ])
    ->withImportNames()              // auto-import use statements
;
