<?php get_header(); ?>
<main class="l-page-main">

    <!-- ページFV -->
    <section class="c-page-fv c-page-fv--staff">
        <div class="c-page-fv__content">
            <h1 class="c-page-fv__title-en">STAFF</h1>
            <p class="c-page-fv__title-ja">社員について</p>
            <p class="c-page-fv__desc">弊社社員のリアルな声を紹介しています。</p>
        </div>
    </section>

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <ol class="c-breadcrumb__list">
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-breadcrumb__link">TOP</a>
                </li>
                <li class="c-breadcrumb__item">STAFF</li>
            </ol>
        </div>
    </nav>

    <!-- スタッフ一覧 -->
    <section class="p-staff">
        <div class="p-staff__inner">
            <ul class="p-staff__list">

                <?php
                $staff_query = new WP_Query([
                    'post_type'      => 'staff',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order date',
                    'order'          => 'ASC',
                ]);
                if ($staff_query->have_posts()) : while ($staff_query->have_posts()) : $staff_query->the_post();
                    $catch_main = function_exists('get_field') ? get_field('catch_main') : '';
                    $catch_sub  = function_exists('get_field') ? get_field('catch_sub')  : '';
                    $job        = function_exists('get_field') ? get_field('job')         : '';
                    $year       = function_exists('get_field') ? get_field('year')        : '';
                ?>
                <li class="p-staff__item">
                    <a href="<?php the_permalink(); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', ['alt' => get_the_title()]); ?>
                            <?php endif; ?>
                            <?php if ($catch_main || $catch_sub) : ?>
                            <div class="p-staff__card-catch">
                                <?php if ($catch_main) : ?>
                                <span class="p-staff__card-catch-line"><?php echo esc_html($catch_main); ?></span>
                                <?php endif; ?>
                                <?php if ($catch_sub) : ?>
                                <span class="p-staff__card-catch-line"><?php echo esc_html($catch_sub); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <?php if ($job) : ?>
                                <span class="p-staff__card-job"><?php echo esc_html($job); ?></span>
                                <?php endif; ?>
                                <?php if ($year) : ?>
                                <span class="p-staff__card-year"><?php echo esc_html($year); ?></span>
                                <?php endif; ?>
                            </p>
                            <p class="p-staff__card-name"><?php the_title(); ?></p>
                        </div>
                    </a>
                </li>
                <?php endwhile; wp_reset_postdata(); else : ?>
                <li class="p-staff__item"><p>スタッフ情報がありません。</p></li>
                <?php endif; ?>

            </ul>
        </div>
    </section>

</main>
<?php get_footer(); ?>
