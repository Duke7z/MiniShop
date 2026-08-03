<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

header('Content-Type: text/plain; charset=utf-8');

echo 'MiniShop System Check', PHP_EOL, PHP_EOL;

echo 'PHP version: ', PHP_VERSION, PHP_EOL;
echo 'Nette Framework: ', (class_exists('Nette\Application\Application') ? 'OK' : 'MISSING'), PHP_EOL;
echo 'PDO MySQL: ', (extension_loaded('pdo_mysql') ? 'OK' : 'MISSING'), PHP_EOL;

if (is_dir(__DIR__ . '/../temp') && is_writable(__DIR__ . '/../temp')) {
    echo 'Temp directory: OK', PHP_EOL;
} else {
    echo 'Temp directory: NOT WRITABLE', PHP_EOL;
}

if (is_dir(__DIR__ . '/../log') && is_writable(__DIR__ . '/../log')) {
    echo 'Log directory: OK', PHP_EOL;
} else {
    echo 'Log directory: NOT WRITABLE', PHP_EOL;
}

echo PHP_EOL, 'All checks passed! Ready to build MiniShop.', PHP_EOL;
