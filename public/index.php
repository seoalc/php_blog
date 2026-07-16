<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

var_dump($connection instanceof mysqli);
exit;

$smarty->assign('pageTitle', $config['app_name']);
$smarty->assign('heading', 'Добро пожаловать!');

$smarty->display('home.tpl');