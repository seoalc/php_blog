<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../src/CategoryRepository.php';
require_once __DIR__ . '/../src/PostRepository.php';

$categories = getAllCategories($connection);
foreach ($categories as &$category) {
    $category['posts'] = getLatestPostsByCategory(
        $connection,
        (int) $category['id']
    );
}

unset($category);

$smarty->assign('pageTitle', $config['app_name']);
$smarty->assign('heading', 'Главная страница сайта');
$smarty->assign('categories', $categories);

$smarty->display('home.tpl');