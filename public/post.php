<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../src/PostRepository.php';

$postId = (int) ($_GET['id'] ?? 0);

$post = getPostById($connection, $postId);

if ($post === null) {
    http_response_code(404);
    exit('Post not found');
}

var_dump($post);
exit;