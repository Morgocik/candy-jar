<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude(['var', 'vendor'])
    ->notPath([
        'config/bundles.php',
        'config/reference.php',
    ])
;

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS2.0'           => true,  // PHP-FIG PER Coding Style 2.0
        'declare_strict_types' => true,  // required for PHP 8.4 project
        'ordered_imports'      => ['sort_algorithm' => 'alpha'],
        'no_unused_imports'    => true,
    ])
    ->setFinder($finder)
;
