<?php

declare(strict_types=1);

// Bootstrap file for Codeception tests
require __DIR__ . '/../vendor/autoload.php';

use Nette\Bootstrap\Configurator;

// Create Nette container for tests
$configurator = new Configurator();
$configurator->setDebugMode(false);
$configurator->setTempDirectory(__DIR__ . '/../temp');
$configurator->addConfig(__DIR__ . '/../config/common.neon');

$container = $configurator->createContainer();

// Make container globally available for tests
$GLOBALS['container'] = $container;
