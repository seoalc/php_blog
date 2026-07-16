<?php

declare(strict_types=1);

function getAllCategories(mysqli $connection): array
{
    $result = $connection->query(
        'SELECT DISTINCT
            categories.id,
            categories.title,
            categories.description
        FROM categories
        INNER JOIN posts_categories
            ON posts_categories.category_id = categories.id
        ORDER BY categories.title ASC'
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}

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