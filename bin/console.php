<?php

require __DIR__ . '/../vendor/autoload.php';

use Rodrifarias\BenchmarkOrmPdo\Command\InsertCommand;
use Symfony\Component\Console\Application;

$app = new Application();
$app->addCommand(new InsertCommand());
$app->run();
