<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категория сайта: {$pageTitle}</title>

    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <section class="main-container">
        <div class="header">
            <div class="logo">Blog</div>
        </div>
        <div class="main-content">
            <div class="page-name">
                <h1>Статьи категории {$pageTitle}</h1>
            </div>
            <div class="category-sort">
                <span>Сортировать:</span>
                <a href="/category/{$category.id}?sort=date" class="{if $sort === 'date'}active{/if}">
                    По дате
                </a>
                <a href="/category/{$category.id}?sort=views" class="{if $sort === 'views'}active{/if}">
                    По просмотрам
                </a>
            </div>
            <div class="posts-list">
                {foreach $posts as $post}
                <div class="post-card">
                    <div class="post-card_image">
                        <img src="/images/{$post.image}" alt="{$post.title}">
                    </div>
                    <div class="post-card_desc">
                        <div class="post-card_desc_title">
                            <h2>{$post.title}</h2>
                        </div>
                        <div class="post-card_desc_date">
                            {$post.created_at}
                        </div>
                        <div class="post-card_desc_text">
                            <p>{$post.description}</p>
                        </div>
                        <div class="post-views">
                            <span>Просмотров: </span>
                            <span>{$post.views}</span>
                        </div>
                        <div class="post-card_desc_read">
                            <p><a href="/post/{$post.id}">читать полностью</a></p>
                        </div>
                    </div>
                </div>
                {/foreach}
            </div>
            {if $totalPages > 1}
                <div class="pagination">
                    {for $pageNumber = 1 to $totalPages}
                        <a
                            href="/category/{$category.id}?sort={$sort}&page={$pageNumber}"
                            class="{if $pageNumber === $page}active{/if}"
                        >
                            {$pageNumber}
                        </a>
                    {/for}
                </div>
            {/if}
        </div>
        <div class="footer">
            <div class="copywright">
                <p>@ All rights reserved 2026</p>
            </div>
        </div>
    </section>
</body>
</html>