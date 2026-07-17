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
        'image' => 'posts/x1476980064.jpg.pagespeed.ic.Fwmvgl-Ke8.webp',
        'views' => 0,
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
        'image' => 'posts/2db4d44f1da509b_1000x480.webp',
        'views' => 0,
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
        'image' => 'posts/ustanovka-XAMPP_thumb.jpg',
        'views' => 0,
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
        'image' => 'posts/1476977754.jpg',
        'views' => 0,
        'categories' => ['JavaScript'],
    ],
    [
        'title' => 'Один класс — одна задача',
        'description' => 'Каждый класс в приложении должен отвечать только за одну конкретную задачу.',
        'content' => '
            <p>Принцип «Один класс — одна задача» (One Class, One Task) устанавливает требование, согласно которому каждый класс в приложении должен выполнять лишь одну конкретную задачу или функциональность. Этот подход способствует созданию более структурированного и предсказуемого кода, а также облегчает его поддержку.</p>
            <h2>Что это даст?</h2>
            <ul>
                <li>Упрощение тестирования: классы с одной задачей легче тестировать, так как они имеют меньше зависимостей и меньшее количество методов.</li>
                <li>Повышение читаемости кода: код становится более понятным, так как каждый класс выполняет только одну функцию.</li>
                <li>Улучшение повторного использования: классы с одной задачей могут быть легко использованы в других частях приложения или в других проектах.</li>
            </ul>
            <p>Тем не менее, важно сохранять баланс между дроблением логики на мелкие классы и чрезмерной детализацией. Не все аспекты логики следует выносить в отдельные классы, необходимо учитывать контекст.</p>
        ',
        'image' => 'posts/laravel-classes.jpg',
        'views' => 0,
        'categories' => ['PHP', 'Laravel'],
    ],
    [
        'title' => 'Введение в Vue.js',
        'description' => 'Данная глава является введением в Vue.js и рассматривает некоторые его фундаментальные концепции.',
        'content' => '
            <p>Vue.js — это прогрессивный JavaScript-фреймворк для создания пользовательских интерфейсов.</p>
            <h2>Описание</h2>
            <p>Vue.js чрезвычайно прост для начинающих программистов, но предлагает расширенные возможности программистам с опытом. Не бойтесь читать длинный список возможностей Vue.js. Написать простые Vue.js-скрипты получится уже через 1-2 часа после начала знакомства с фреймворком.</p>
        ',
        'image' => 'posts/vue.jpg',
        'views' => 0,
        'categories' => ['JavaScript', 'Vue.js'],
    ],
    [
        'title' => 'Арифметические операторы в PHP',
        'description' => 'Данная глава посвящена арифметическим операторам в языке программирования PHP.',
        'content' => '
            <p>Арифметические операторы в PHP используются для выполнения математических операций над переменными.</p>
            <h2>Описание</h2>
            <p>PHP предоставляет стандартные арифметические операторы, такие как сложение, вычитание, умножение и деление.</p>
        ',
        'image' => 'posts/PHP-Operators.webp',
        'views' => 0,
        'categories' => ['PHP'],
    ],
    [
        'title' => 'Переменные в PHP',
        'description' => 'Данная глава посвящена переменным в языке программирования PHP.',
        'content' => '
            <p>Переменные в PHP используются для хранения данных.</p>
            <h2>Описание</h2>
            <p>PHP предоставляет различные типы переменных, такие как строки, числа, массивы и объекты.</p>
        ',
        'image' => 'posts/variables.jpg',
        'views' => 0,
        'categories' => ['PHP'],
    ],
    [
        'title' => 'Переменные в JavaScript',
        'description' => 'Данная глава посвящена переменным в языке программирования JavaScript.',
        'content' => '
            <p>Переменные в JavaScript используются для хранения данных.</p>
            <h2>Описание</h2>
            <p>JavaScript предоставляет различные типы переменных, такие как строки, числа, массивы и объекты.</p>
        ',
        'image' => 'posts/images.jfif',
        'views' => 0,
        'categories' => ['JavaScript'],
    ],
    [
        'title' => 'Декларативный рендеринг в Vue.js',
        'description' => 'Данная глава посвящена декларативному рендерингу в фреймворке Vue.js.',
        'content' => '
            <p>Декларативный рендеринг в Vue.js позволяет описывать интерфейс пользователя в терминах данных.</p>
            <h2>Описание</h2>
            <p>Vue.js предоставляет мощный механизм декларативного рендеринга, который упрощает создание динамических пользовательских интерфейсов.</p>
            <p>Основной особенностью Vue является декларативный рендеринг: используя синтаксис шаблонов, расширяющий HTML, мы можем описать, как должен выглядеть HTML на основе состояния JavaScript. Когда состояние меняется, HTML обновляется автоматически.</p>
        ',
        'image' => 'posts/hq720.jpg',
        'views' => 0,
        'categories' => ['Vue.js'],
    ],
    [
        'title' => 'Типы данных в PHP',
        'description' => 'Данная глава посвящена типам данных в языке программирования PHP.',
        'content' => '
            <p>Типы данных в PHP используются для определения типа значений, которые могут быть хранены в переменных.</p>
            <h2>Описание</h2>
            <p>PHP предоставляет различные типы данных, такие как строки, числа, массивы и объекты.</p>
        ',
        'image' => 'posts/php-data-types.jfif',
        'views' => 0,
        'categories' => ['PHP'],
    ],
    [
        'title' => '6 Трюков в PHP, которые вы должны знать',
        'description' => 'Недавно нашел англоязычную статью, в которой описывались приемы сокращения PHP-кода. Признаюсь, некоторые методы мне были известны, а о некоторых я даже не подозревал',
        'content' => '
            <p>Недавно нашел англоязычную статью, в которой описывались приемы сокращения PHP-кода. Признаюсь, некоторые методы мне были известны, а о некоторых я даже не подозревал. «${0}» и «0» — ведь это хорошее название для переменной, почему нет… Как вам ??? Но я уверен, что когда нет переменной, нет и проблемы. Поэтому приведу несколько приемов, которые делают Ваш код короче и труднее для восприятия :)</p>
            <h2>Описание</h2>
            <p>1.Используйте || (или) и && (и) вместо if</p>
            <p>4.В некоторых случаях PHP требует от вас создания переменной. Например, при получении массива элементов, когда массив возвращается функцией:</p>
        ',
        'image' => 'posts/php-tricks.png',
        'views' => 0,
        'categories' => ['PHP'],
    ],
    [
        'title' => 'Как cоздать Файл Phpinfo и Проверить Информацию о PHP',
        'description' => 'Введение Любое программное обеспечение, которое вы хотите запустить на вашем веб сервере имеет определенные требования, которым он должен соответствовать',
        'content' => '
            <p>Любое программное обеспечение, которое вы хотите запустить на вашем веб сервере имеет определенные требования, которым он должен соответствовать. К примеру, для WordPress требуется PHP версии 5.6 и выше.</p>
            <h2>Описание</h2>
            <p>Создаем файл с помощью графической панели управления хостингом в корневой директории вашего сайта или в обычном блокноте на локальном ПК в данном случае назовем его как phpinfo.php</p>
            <p>Если Вы создавали данный файл на локальном ПК то загрузите его в публичную директорию вашего сайта посредством FTP.</p>
        ',
        'image' => 'posts/php-info.png',
        'views' => 0,
        'categories' => ['PHP'],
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