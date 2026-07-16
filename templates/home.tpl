<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница сайта</title>

    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <section class="main-container">
        <div class="header">
            <div class="logo">Blog</div>
        </div>
        <div class="main-content">
            <div class="page-name">
                <h1>{$heading}</h1>
            </div>
            
            <div class="categories-list">
                <div>
                    <h2>Категории</h2>
                </div>

                {foreach $categories as $category}
                    <div class="category-container">
                        <div class="category-name">
                            <h3>{$category.title}</h3>
                        </div>

                        <div class="category-description">
                            {$category.description}
                        </div>

                        <div class="three-latest-posts">
                            <div class="three-latest-posts__name">
                                Последние статьи категории:
                            </div>

                            <div class="three-latest-posts__list">
                                {foreach $category.posts as $post}
                                    <div class="three-latest-posts__list_one">
                                        <div class="three-latest-posts__list_one_name">
                                            <h4>
                                                <a href="/post/{$post.id}">
                                                    {$post.title}
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                {/foreach}
                            </div>
                            <div class="category-actions">
                                <a href="/category/{$category.id}" class="button">
                                    Все статьи →
                                </a>
                            </div>
                        </div>
                    </div>
                {/foreach}
            </div>
        </div>
        <div class="footer">
            <div class="copywright">
                <p>&copy; All rights reserved 2026</p>
            </div>
        </div>
    </section>
</body>
</html>