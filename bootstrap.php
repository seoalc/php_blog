<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

$config = require_once __DIR__ . '/config/config.php';

$dbConnection = require_once __DIR__ . '/src/Database.php';

$smarty = new Smarty\Smarty();

$smarty->setTemplateDir(__DIR__ . '/templates');
$smarty->setCompileDir(__DIR__ . '/templates_c');