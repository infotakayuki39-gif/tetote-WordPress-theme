<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<?php
$catch_main = function_exists('get_field') ? get_field('catch_main') : '';
$catch_sub  = function_exists('get_field') ? get_field('catch_sub')  : '';
$job        = function_exists('get_field') ? get_field('job')         : '';
$year       = function_exists('get_field') ? get_field('year')        : '';
$profile    = function_exists('get_field') ? get_field('profile')     : '';
?>
<main class="l-page-main">

    <!-- スタッフ詳細FV -->
    <section class="p-staff-fv">
        <div class="p-staff-fv__inner">

            <div class="p-staff-fv__content">
                <div class="p-staff-fv__catch">
                    <h1 class="p-staff-fv__catch-main"><?php echo $catch_main ? esc_html($catch_main) : ''; ?></h1>
                    <p class="p-staff-fv__catch-sub"><?php echo $catch_sub ? esc_html($catch_sub) : ''; ?></p>
                </div>
                <p class="p-staff-fv__job"><?php echo $job ? esc_html($job) : ''; ?></p>
                <div class="p-staff-fv__name-row">
                    <span class="p-staff-fv__name"><?php the_title(); ?></span>
                    <span class="p-staff-fv__year"><?php echo $year ? esc_html($year) : ''; ?></span>
                </div>
                <?php if ($profile) : ?>
                <p class="p-staff-fv__desc"><?php echo esc_html($profile); ?></p>
                <?php endif; ?>
            </div>

            <div class="p-staff-fv__img-wrap">
                <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('full', ['class' => 'p-staff-fv__img', 'alt' => get_the_title()]); ?>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- パンくず -->
    <?php $name_romaji = function_exists('get_field') ? get_field('name_romaji') : ''; ?>
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <ol class="c-breadcrumb__list">
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-breadcrumb__link">TOP</a>
                </li>
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/staff/')); ?>" class="c-breadcrumb__link">STAFF</a>
                </li>
                <li class="c-breadcrumb__item">
                    <?php echo $name_romaji ? esc_html($name_romaji) : esc_html(get_the_title()); ?></li>
            </ol>
        </div>
    </nav>

    <!-- インタビュー本文 -->
    <section class="p-staff-interview">
        <div class="p-staff-interview__inner">

            <!-- メインコンテンツ -->
            <div class="p-staff-interview__main">
                <?php the_content(); ?>
            </div>

            <!-- サイドバー（目次） -->
            <aside class="p-staff-interview__sidebar">
                <div class="p-staff-interview__toc">
                    <p class="p-staff-interview__toc-label">目次</p>
                    <ul class="p-staff-interview__toc-list">

                        <li class="p-staff-interview__toc-item">
                            <a href="#staff-business" class="p-staff-interview__toc-link">・普段の業務内容について</a>
                        </li>
                        <li class="p-staff-interview__toc-item">
                            <a href="#staff-student" class="p-staff-interview__toc-link">・学生時代に力を入れたことは？</a>
                        </li>
                        <li class="p-staff-interview__toc-item">
                            <a href="#staff-reason" class="p-staff-interview__toc-link">・TETOTEを志望した理由は？</a>
                        </li>
                        <li class="p-staff-interview__toc-item">
                            <a href="#staff-reward" class="p-staff-interview__toc-link">・やりがいを感じる瞬間は？</a>
                        </li>
                        <li class="p-staff-interview__toc-item">
                            <a href="#staff-colleague" class="p-staff-interview__toc-link">・どんな人と一緒に働きたい？</a>
                        </li>
                        <li class="p-staff-interview__toc-item">
                            <a href="#staff-message" class="p-staff-interview__toc-link">・応募者へのメッセージ</a>
                        </li>
                    </ul>
                </div>
            </aside>

        </div>
    </section>

    <!-- その他のメンバー -->
    <section class="p-staff-others">
        <div class="p-staff-others__inner">
            <h2 class="p-staff-others__heading">その他のメンバー</h2>
            <ul class="p-staff__list">

                <?php
                if (get_the_title() === '西村 優') {
                    $picks = [];
                    foreach (['高橋 智', '高田 凛', '橘 光'] as $name) {
                        $p = get_page_by_title($name, OBJECT, 'staff');
                        if ($p) $picks[] = $p->ID;
                    }
                    $others_query = new WP_Query([
                        'post_type'      => 'staff',
                        'post__in'       => $picks ?: [0],
                        'orderby'        => 'post__in',
                        'posts_per_page' => 3,
                    ]);
                } else {
                    $others_query = new WP_Query([
                        'post_type'      => 'staff',
                        'posts_per_page' => 3,
                        'post__not_in'   => [get_the_ID()],
                        'orderby'        => 'rand',
                    ]);
                }
                if ($others_query->have_posts()) : while ($others_query->have_posts()) : $others_query->the_post();
                    $o_catch_main = function_exists('get_field') ? get_field('catch_main') : '';
                    $o_catch_sub  = function_exists('get_field') ? get_field('catch_sub')  : '';
                    $o_job        = function_exists('get_field') ? get_field('job')         : '';
                    $o_year       = function_exists('get_field') ? get_field('year')        : '';
                ?>
                <li class="p-staff__item">
                    <a href="<?php the_permalink(); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large', ['alt' => get_the_title()]); ?>
                            <?php endif; ?>
                            <?php if ($o_catch_main || $o_catch_sub) : ?>
                            <div class="p-staff__card-catch">
                                <?php if ($o_catch_main) : ?>
                                <span class="p-staff__card-catch-line"><?php echo esc_html($o_catch_main); ?></span>
                                <?php endif; ?>
                                <?php if ($o_catch_sub) : ?>
                                <span class="p-staff__card-catch-line"><?php echo esc_html($o_catch_sub); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <?php if ($o_job) : ?>
                                <span class="p-staff__card-job"><?php echo esc_html($o_job); ?></span>
                                <?php endif; ?>
                                <?php if ($o_year) : ?>
                                <span class="p-staff__card-year"><?php echo esc_html($o_year); ?></span>
                                <?php endif; ?>
                            </p>
                            <p class="p-staff__card-name"><?php the_title(); ?></p>
                        </div>
                    </a>
                </li>
                <?php endwhile; wp_reset_postdata(); endif; ?>

            </ul>
        </div>
    </section>

</main>
<?php endwhile; endif; ?>
<?php get_footer(); ?>