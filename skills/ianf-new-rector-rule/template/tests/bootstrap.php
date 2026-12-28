<?php

declare(strict_types=1);

// Infection puts a mutant in place by intercepting the include of its class's file. Rector runs
// PHPStan's FileReadTrapStreamWrapper while it reflects, which puts PHP's own file stream wrapper
// back, so a class first loaded while a rule runs would load without its mutant. Loading every
// class of src/ here, before any rule runs, puts each mutant in place.
require __DIR__ . '/../vendor/autoload.php';

foreach (glob(__DIR__ . '/../src/*.php') ?: [] as $file) {
    require_once $file;
}
