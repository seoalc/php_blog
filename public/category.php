<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../src/CategoryRepository.php';
require_once __DIR__ . '/../src/PostRepository.php';

$categoryId = (int) ($_GET['id'] ?? 0);
$sort = $_GET['sort'] ?? 'date';

$category = getCategoryById($connection, $categoryId);

if ($category === null) {
    http_response_code(404);
    exit('Category not found');
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 6;
$offset = ($page - 1) * $limit;

$totalPosts = countPostsByCategory($connection, $categoryId);
$totalPages = (int) ceil($totalPosts / $limit);

$posts = getPostsByCategory(
    $connection,
    $categoryId,
    $sort,
    $limit,
    $offset
);

$smarty->assign('pageTitle', $category['title']);
$smarty->assign('category', $category);
$smarty->assign('posts', $posts);
$smarty->assign('sort', $sort);
$smarty->assign('page', $page);
$smarty->assign('totalPages', $totalPages);

$smarty->display('category.tpl');