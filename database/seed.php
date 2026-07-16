<?php

declare(strict_types=1);

$connection = require __DIR__ . '/../src/Database.php';

echo "Database seeding started." . PHP_EOL;

$connection->query('SET FOREIGN_KEY_CHECKS = 0');

try {
    $connection->query('TRUNCATE TABLE posts_categories');
    $connection->query('TRUNCATE TABLE posts');
    $connection->query('TRUNCATE TABLE categories');
} finally {
    $connection->query('SET FOREIGN_KEY_CHECKS = 1');
}

echo 'Tables cleared.' . PHP_EOL;

$categories = [

    [
        'title' => 'PHP',
        'description' => 'Posts about PHP programming language.'
    ],

    [
        'title' => 'Laravel',
        'description' => 'Posts about Laravel framework.'
    ],

    [
        'title' => 'JavaScript',
        'description' => 'Posts about JavaScript programming language.'
    ],

    [
        'title' => 'Vue.js',
        'description' => 'Posts about Vue.js framework.'
    ],

];

$stmt = $connection->prepare('INSERT INTO categories (title, description) VALUES (?, ?)');

foreach ($categories as $categoryData) {
    echo "Inserting category: {$categoryData['title']}" . PHP_EOL;

    $title = $categoryData['title'];
    $description = $categoryData['description'];
    $stmt->bind_param('ss', $title, $description);
    $stmt->execute();
}
echo 'Categories inserted.' . PHP_EOL;

$posts = [

    [
        'title' => 'Введение в PHP',
        'description' => 'Что такое PHP и что он умеет делать',
        'content' => '
            <p>PHP (рекурсивный акроним словосочетания PHP: Hypertext Preprocessor) — распространённый язык программирования общего назначения с открытым исходным кодом, который сконструировали специально для веб-разработки и который встраивают в HTML-разметку.</p>
            <h2>Описание</h2>
            <p>Язык PHP чрезвычайно прост для начинающих программистов, но предлагает расширенные возможности программистам с опытом. Не бойтесь читать длинный список возможностей PHP. Написать простые PHP-скрипты получится уже через 1-2 часа после начала знакомства с языком.</p>
        ',
        'image' => 'posts/vvedenie-v-php.jpg',
        'views' => 15,
        'categories' => ['PHP'],
    ],
    [
        'title' => 'Знакомство с Laravel',
        'description' => 'Краткое введение в Laravel для начинающих разработчиков.',
        'content' => '
            <p>Laravel — это PHP-фреймворк для создания веб-приложений.</p>
            <h2>Основные возможности</h2>
            <p>Фреймворк предоставляет маршрутизацию, ORM и шаблонизацию.</p>
        ',
        'image' => 'posts/laravel.jpg',
        'views' => 15,
        'categories' => ['PHP', 'Laravel'],
    ],
    [
        'title' => 'Установка PHP. Установка XAMPP',
        'description' => 'Для работы с PHP необходимо иметь следующее программное обеспечение: PHP, веб-сервер, поддерживающий PHP (мы будем использовать Apache) и сервер базы данных (мы будем использовать MySQL).',
        'content' => '
            <p>Для работы с PHP необходимо иметь следующее программное обеспечение:</p>
            <ul>
                <li>PHP</li>
                <li>веб-сервер, поддерживающий PHP (мы будем использовать Apache)</li>
                <li>сервер базы данных (мы будем использовать MySQL)</li>
            </ul>
            <p>Для удобства мы будем использовать XAMPP, который включает в себя все необходимое программное обеспечение.</p>
            <h2>Установка XAMPP в Windows</h2>
            <p>XAMPP — это бесплатная кроссплатформенная сборка веб-сервера, содержащая Apache, MySQL, интерпретатор скриптов PHP, язык программирования Perl и большое количество дополнительных библиотек, позволяющих запустить полноценный веб-сервер.</p>
        ',
        'image' => 'posts/xampp.jpg',
        'views' => 15,
        'categories' => ['PHP'],
    ],
    [
        'title' => 'Введение в JavaScript',
        'description' => 'Данная глава является введением в JavaScript и рассматривает некоторые его фундаментальные концепции.',
        'content' => '
            <p>JavaScript — это язык программирования, который используется для создания интерактивных веб-страниц.</p>
            <h2>Описание</h2>
            <p>JavaScript чрезвычайно прост для начинающих программистов, но предлагает расширенные возможности программистам с опытом. Не бойтесь читать длинный список возможностей JavaScript. Написать простые JavaScript-скрипты получится уже через 1-2 часа после начала знакомства с языком.</p>
        ',
        'image' => 'posts/javascript.jpg',
        'views' => 15,
        'categories' => ['JavaScript'],
    ],

];

$stmt = $connection->prepare('INSERT INTO posts (title, description, content, image, views) VALUES (?, ?, ?, ?, ?)');

$categoryStmt = $connection->prepare('SELECT id FROM categories WHERE title = ?');
$postCategoryStmt = $connection->prepare('INSERT INTO posts_categories (post_id, category_id) VALUES (?, ?)');

foreach ($posts as $postData) {
    echo "Inserting post: {$postData['title']}" . PHP_EOL;

    $title = $postData['title'];
    $description = $postData['description'];
    $content = $postData['content'];
    $image = $postData['image'];
    $views = $postData['views'];

    $stmt->bind_param(
        'ssssi',
        $title,
        $description,
        $content,
        $image,
        $views
    );
    $stmt->execute();

    $insertedPostId = $stmt->insert_id;

    foreach ($postData['categories'] as $categoryTitle) {
        echo "Linking category: {$categoryTitle}" . PHP_EOL;

        $categoryStmt->bind_param('s', $categoryTitle);
        $categoryStmt->execute();
        $categoryResult = $categoryStmt->get_result();
        $categoryInfo = $categoryResult->fetch_assoc();
        echo "Category ID: {$categoryInfo['id']}" . PHP_EOL;

        $categoryId = $categoryInfo['id'];

        $postCategoryStmt->bind_param(
            'ii',
            $insertedPostId,
            $categoryId
        );

        $postCategoryStmt->execute();

    }
}