<?php get_header(); ?>
<main class="l-page-main">

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <ol class="c-breadcrumb__list">
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-breadcrumb__link">TOP</a>
                </li>
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="c-breadcrumb__link">BLOG</a>
                </li>
                <li class="c-breadcrumb__item"><?php the_title(); ?></li>
            </ol>
        </div>
    </nav>

    <!-- 記事本文 -->
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article class="p-blog-detail">
        <div class="p-blog-detail__inner">

            <header class="p-blog-detail__header">
                <p class="p-blog-detail__meta">
                    <span class="p-blog-detail__category">
                        <img src="<?php echo esc_url(get_theme_file_uri('/images/categorry.svg')); ?>" alt="" width="14" height="14" aria-hidden="true">
                        <?php $cats = get_the_category(); if ($cats) echo esc_html($cats[0]->name); ?>
                    </span>
                    <span class="p-blog-detail__date"><?php echo get_the_date('Y.m.d'); ?></span>
                </p>
                <h1 class="p-blog-detail__title"><?php the_title(); ?></h1>
            </header>

            <div class="p-blog-detail__body">
                <?php the_content(); ?>
            </div>

        </div>
    </article>
    <?php endwhile; endif; ?>

    <!-- 前後ナビ -->
    <?php
    $prev_post = get_previous_post();
    $next_post = get_next_post();
    if ($prev_post || $next_post) :
    ?>
    <section class="p-blog-nav">
        <h2 class="p-blog-nav__heading-hidden">前後の記事</h2>
        <div class="p-blog-nav__inner">

            <?php if ($prev_post) : ?>
            <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="p-blog-nav__item p-blog-nav__item--prev">
                <span class="p-blog-nav__arrow" aria-hidden="true">
                    <img src="<?php echo esc_url(get_theme_file_uri('/images/round-arrow-left.svg')); ?>" alt="" width="24" height="24">
                </span>
                <div class="p-blog-nav__text">
                    <p class="p-blog-nav__item-title"><?php echo esc_html(get_the_title($prev_post)); ?></p>
                    <p class="p-blog-nav__item-date"><?php echo get_the_date('Y.m.d', $prev_post); ?></p>
                </div>
            </a>
            <?php else : ?>
            <span class="p-blog-nav__item p-blog-nav__item--prev p-blog-nav__item--empty"></span>
            <?php endif; ?>

            <span class="p-blog-nav__divider" aria-hidden="true"></span>

            <?php if ($next_post) : ?>
            <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="p-blog-nav__item p-blog-nav__item--next">
                <div class="p-blog-nav__text">
                    <p class="p-blog-nav__item-title"><?php echo esc_html(get_the_title($next_post)); ?></p>
                    <p class="p-blog-nav__item-date"><?php echo get_the_date('Y.m.d', $next_post); ?></p>
                </div>
                <span class="p-blog-nav__arrow" aria-hidden="true">
                    <img src="<?php echo esc_url(get_theme_file_uri('/images/round-arrow-right.svg')); ?>" alt="" width="24" height="24">
                </span>
            </a>
            <?php else : ?>
            <span class="p-blog-nav__item p-blog-nav__item--next p-blog-nav__item--empty"></span>
            <?php endif; ?>

        </div>
    </section>
    <?php endif; ?>

</main>
<?php get_footer(); ?>
