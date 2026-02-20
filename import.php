#!/usr/bin/env php
<?php
require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Console\Application;
use App\Command\ImportCommand;

$console = new Application('CSV Import CLI', '1.0');
$console->addCommand(new ImportCommand());

$console->run();