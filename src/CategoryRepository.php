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

function getCategoryById(mysqli $connection, int $categoryId): ?array
{
    $statement = $connection->prepare(
        'SELECT
            categories.id,
            categories.title,
            categories.description
         FROM categories
         WHERE categories.id = ?'
    );

    $statement->bind_param('i', $categoryId);
    $statement->execute();

    $result = $statement->get_result();
    return $result->fetch_assoc() ?: null;
}