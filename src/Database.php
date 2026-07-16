<?php

declare(strict_types=1);

$databaseConfig = require __DIR__ . '/../config/database.php';

$connection = new mysqli(
    $databaseConfig['host'],
    $databaseConfig['username'],
    $databaseConfig['password'],
    $databaseConfig['database'],
    $databaseConfig['port']
);

$connection->set_charset('utf8mb4');

return $connection;