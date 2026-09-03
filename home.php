<?php get_header(); ?>
<main class="l-page-main">

    <!-- ページFV -->
    <section class="c-page-fv c-page-fv--blog">
        <div class="c-page-fv__content">
            <h1 class="c-page-fv__title-en">BLOG</h1>
            <p class="c-page-fv__title-ja">採用ブログ</p>
            <p class="c-page-fv__desc">採用情報やイベント情報などをご紹介します。</p>
        </div>
    </section>

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } else { ?>
            <ol class="c-breadcrumb__list">
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-breadcrumb__link">TOP</a>
                </li>
                <li class="c-breadcrumb__item">BLOG</li>
            </ol>
            <?php } ?>
        </div>
    </nav>

    <!-- ブログ記事一覧 -->
    <section class="p-blog-list">
        <div class="p-blog-list__inner">
            <h2 class="p-blog-list__heading">ブログ記事一覧</h2>
            <ul class="p-blog__list">

                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <li class="p-blog__item">
                    <a href="<?php the_permalink(); ?>" class="p-blog__link">
                        <div class="p-blog__img">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', ['alt' => get_the_title()]); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url(get_theme_file_uri('/images/p-blog01.jpg')); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="p-blog__body">
                            <p class="p-blog__tag">
                                <img src="<?php echo esc_url(get_theme_file_uri('/images/categorry.svg')); ?>" alt="" width="14" height="14" aria-hidden="true">
                                <?php
                                $cats = get_the_category();
                                if ($cats) echo esc_html($cats[0]->name);
                                ?>
                            </p>
                            <p class="p-blog__item-title"><?php the_title(); ?></p>
                            <p class="p-blog__date"><?php echo get_the_date('Y.m.d'); ?></p>
                        </div>
                    </a>
                </li>
                <?php endwhile; else : ?>
                <li class="p-blog__item">
                    <p>記事がありません。</p>
                </li>
                <?php endif; ?>

            </ul>

            <!-- ページネーション -->
            <?php
            global $wp_query;
            $paged       = max(1, get_query_var('paged'));
            $total_pages = (int) $wp_query->max_num_pages;
            if ($total_pages > 1) :
            ?>
            <nav class="p-blog-list__pagination" aria-label="ページ選択">
                <ol class="p-pagination">
                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                    <li class="p-pagination__item">
                        <?php if ($i === $paged) : ?>
                        <span class="p-pagination__link p-pagination__link--active" aria-current="page"><?php echo $i; ?></span>
                        <?php else : ?>
                        <a href="<?php echo esc_url(get_pagenum_link($i)); ?>" class="p-pagination__link"><?php echo $i; ?></a>
                        <?php endif; ?>
                    </li>
                    <?php endfor; ?>
                </ol>
            </nav>
            <?php endif; ?>

        </div>
    </section>

</main>
<?php get_footer(); ?>
