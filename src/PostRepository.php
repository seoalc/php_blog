<?php

declare(strict_types=1);

function getLatestPostsByCategory(
    mysqli $connection,
    int $categoryId,
    int $limit = 3
): array {
    $statement = $connection->prepare(
        'SELECT
            posts.id,
            posts.title,
            posts.description,
            posts.image,
            posts.views,
            posts.created_at
         FROM posts
         INNER JOIN posts_categories
             ON posts_categories.post_id = posts.id
         WHERE posts_categories.category_id = ?
         ORDER BY posts.created_at DESC
         LIMIT ?'
    );

    $statement->bind_param('ii', $categoryId, $limit);
    $statement->execute();

    return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getPostsByCategory(
    mysqli $connection,
    int $categoryId,
    string $sort = 'date',
    int $limit = 6,
    int $offset = 0
): array {
    $sortColumns = [
        'date' => 'posts.created_at',
        'views' => 'posts.views',
    ];

    $orderBy = $sortColumns[$sort] ?? $sortColumns['date'];

    $statement = $connection->prepare(
        "SELECT
            posts.id,
            posts.title,
            posts.description,
            posts.image,
            posts.views,
            DATE_FORMAT(posts.created_at, '%d.%m.%Y') AS created_at
         FROM posts
         INNER JOIN posts_categories
             ON posts_categories.post_id = posts.id
         WHERE posts_categories.category_id = ?
         ORDER BY {$orderBy} DESC, posts.id DESC
         LIMIT ? OFFSET ?"
    );

    $statement->bind_param(
        'iii',
        $categoryId,
        $limit,
        $offset
    );

    $statement->execute();

    return $statement
        ->get_result()
        ->fetch_all(MYSQLI_ASSOC);
}

function countPostsByCategory(
    mysqli $connection,
    int $categoryId
): int {
    $statement = $connection->prepare(
        'SELECT COUNT(*) AS total
         FROM posts_categories
         WHERE category_id = ?'
    );

    $statement->bind_param('i', $categoryId);
    $statement->execute();

    $result = $statement->get_result()->fetch_assoc();

    return (int) $result['total'];
}

function getPostById(
    mysqli $connection,
    int $postId
): ?array {
    $statement = $connection->prepare(
        "SELECT
            posts.id,
            posts.title,
            posts.description,
            posts.content,
            posts.image,
            posts.views,
            DATE_FORMAT(posts.created_at, '%d.%m.%Y') AS created_at
         FROM posts
         WHERE posts.id = ?"
    );

    $statement->bind_param('i', $postId);
    $statement->execute();

    $result = $statement->get_result();

    return $result->fetch_assoc() ?: null;
}

function incrementPostViews(
    mysqli $connection,
    int $postId
): void {
    $statement = $connection->prepare(
        "UPDATE posts
         SET views = views + 1
         WHERE id = ?"
    );

    $statement->bind_param('i', $postId);
    $statement->execute();
}

function getRelatedPosts(
    mysqli $connection,
    int $postId,
    int $limit = 3
): array {
    $statement = $connection->prepare(
        "SELECT DISTINCT
            posts.id,
            posts.title,
            posts.description,
            posts.image
        FROM posts
        INNER JOIN posts_categories
            ON posts_categories.post_id = posts.id
        WHERE posts_categories.category_id IN (
            SELECT category_id
            FROM posts_categories
            WHERE post_id = ?
        )
        AND posts.id != ?
        LIMIT ?"
    );

    $statement->bind_param('iii', $postId, $postId, $limit);
    $statement->execute();

    return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
}