<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категория сайта</title>

    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <section class="main-container">
        <div class="header">
            <div class="logo">Blog</div>
        </div>
        <div class="main-content">
            <div class="page-name">
                <h1>{$post.title}</h1>
            </div>
            <hr>
            <div class="post-image">
                <img src="/images/{$post.image}" alt="{$post.title}">
            </div>
            <div class="post-text">
                {$post.content}
            </div>
            <div class="post-views_one">
                <span>Просмотров: </span>
                <span>{$post.views}</span>
            </div>
            <hr>
            <div class="similar-posts">
                <p class="similar-posts_block_name">Похожие статьи</p>
                <div class="similar-posts_list">
                    {foreach $relatedPosts as $relatedPost}
                    <div class="similar-posts_list_card">
                        <div class="similar-posts_list_card_image">
                            <img src="/images/{$relatedPost.image}" alt="{$relatedPost.title}">
                        </div>
                        <div class="similar-posts_list_desc">
                            <div class="similar-posts_list_desc_title">
                                <p>{$relatedPost.title}</p>
                            </div>
                            <div class="similar-posts_list_desc_text">
                                <p>{$relatedPost.description}</p>
                            </div>
                            <div class="similar-posts_list_desc_read">
                                <p><a href="/post/{$relatedPost.id}">читать полностью</a></p>
                            </div>
                        </div>
                    </div>
                    {/foreach}
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="copywright">
                <p>@ All rights reserved 2026</p>
            </div>
        </div>
    </section>
</body>
</html>