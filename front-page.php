<?php get_header(); ?>
<main>
    <section class="p-hero">

        <!-- スライダー（2枚に変更） -->
        <div class="p-hero__slider">
            <div class="p-hero__slide p-hero__slide--1 is-active"></div>
            <div class="p-hero__slide p-hero__slide--2"></div>
        </div>

        <!-- テキスト -->
        <div class="p-hero__content">
            <h1 class="p-hero__title">
                BECOME A<br>CHALLENGER.
            </h1>
            <p class="p-hero__subtitle">君の挑戦が、意思が、未来を変える</p>
        </div>

        <!-- NEWS -->
        <?php
        $hero_news   = get_posts(['numberposts' => 1, 'post_status' => 'publish']);
        $hero_news_title = $hero_news ? esc_html(get_the_title($hero_news[0])) : '';
        $hero_news_url   = $hero_news ? esc_url(get_permalink($hero_news[0])) : esc_url(home_url('/blog/'));
        ?>
        <div class="p-hero__news">
            <div class="p-hero__news-inner">
                <span class="p-hero__news-label">NEWS</span>
                <a href="<?php echo $hero_news_url; ?>" class="p-hero__news-link">
                    <span class="p-hero__news-text p-hero__news-text--pc"><?php echo $hero_news_title; ?></span>
                    <span class="p-hero__news-text p-hero__news-text--sp"><?php echo $hero_news_title; ?></span>
                    <span class="p-hero__news-more">VIEW MORE <img
                            src="<?php echo esc_url(get_theme_file_uri("/images/arrow.svg")); ?>" alt="" width="10"
                            height="10"></span>
                </a>
            </div>
        </div>

    </section>

    <section class="p-about">
        <div class="p-about__slider-wrap">

            <div class="swiper p-about__slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide p-about__slide p-about__slide--odd">
                        <div class="p-about__slide-img">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/slide01.jpg")); ?>"
                                alt="電話で対応しながらパソコンで業務にあたる社員">
                        </div>
                    </div>
                    <div class="swiper-slide p-about__slide p-about__slide--even">
                        <div class="p-about__slide-img">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/slide02.jpg")); ?>"
                                alt="カフェスペースでノートパソコンを使って働く社員">
                        </div>
                    </div>
                    <div class="swiper-slide p-about__slide p-about__slide--odd">
                        <div class="p-about__slide-img">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/slide03.jpg")); ?>"
                                alt="書類を手に打ち合わせをする社員">
                        </div>
                    </div>
                    <div class="swiper-slide p-about__slide p-about__slide--even">
                        <div class="p-about__slide-img">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/slide01.jpg")); ?>"
                                alt="電話で対応しながらパソコンで業務にあたる社員">
                        </div>
                    </div>
                    <div class="swiper-slide p-about__slide p-about__slide--odd">
                        <div class="p-about__slide-img">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/slide02.jpg")); ?>"
                                alt="カフェスペースでノートパソコンを使って働く社員">
                        </div>
                    </div>
                    <div class="swiper-slide p-about__slide p-about__slide--even">
                        <div class="p-about__slide-img">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/slide03.jpg")); ?>"
                                alt="書類を手に打ち合わせをする社員">
                        </div>
                    </div>
                </div>
            </div>

            <!-- テキストオーバーレイ -->
            <h2 class="p-about__catch">
                <span class="p-about__catch-text">後悔しないキャリアを作る、</span>
                <span class="p-about__catch-text">それこそが、我々の使命だ</span>
            </h2>

        </div>

        <!-- テキストエリア -->
        <div class="p-about__content">
            <div class="p-about__content-inner">
                <p class="p-about__text">
                    「人手不足」<br>
                    今の日本が抱えるこの社会課題に挑み、<br>
                    企業と個人の可能性を最大限に引き出す。<br>
                    それが私達の役目。
                </p>
                <p class="p-about__text">
                    単につなぐだけじゃない。<br>
                    「手と手」を取り合っていけるような、<br>
                    持続可能な社会を、一緒に作りませんか？
                </p>
                <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="c-btn">VIEW MORE</a>
            </div>
        </div>

    </section>

    <section class="p-member">
        <div class="p-member__head">
            <div class="p-member__head-inner">
                <p class="p-member__bg-text">MEMBER</p>
                <div class="p-member__title-wrap">
                    <h2 class="p-member__title">人を知る</h2>
                    <p class="p-member__desc">
                        TETOTEの社員がどういった信念を持って働いているのか、<br>
                        一日のスケジュールや仕事内容などを紹介します。
                    </p>
                </div>
            </div>
        </div>

        <div class="swiper p-member__slider">
            <div class="swiper-wrapper">

                <?php
                $member_query = new WP_Query([
                    'post_type'      => 'staff',
                    'posts_per_page' => -1,
                    'orderby'        => 'menu_order date',
                    'order'          => 'ASC',
                ]);
                $i = 0;
                if ($member_query->have_posts()) : while ($member_query->have_posts()) : $member_query->the_post();
                    $catch_main = function_exists('get_field') ? get_field('catch_main') : '';
                    $catch_sub  = function_exists('get_field') ? get_field('catch_sub')  : '';
                    $job        = function_exists('get_field') ? get_field('job')         : '';
                    $year       = function_exists('get_field') ? get_field('year')        : '';
                    $stagger    = ($i % 2 === 1) ? ' p-member__slide--stagger' : '';
                    $i++;
                ?>
                <div class="swiper-slide p-member__slide<?php echo $stagger; ?>">
                    <a href="<?php the_permalink(); ?>" class="p-member__card">
                        <div class="p-member__card-img">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', ['alt' => get_the_title()]); ?>
                            <?php endif; ?>
                            <?php if ($catch_main || $catch_sub) : ?>
                            <div class="p-member__card-catch">
                                <?php if ($catch_main) : ?>
                                <p class="p-member__card-catch-line"><?php echo esc_html($catch_main); ?></p>
                                <?php endif; ?>
                                <?php if ($catch_sub) : ?>
                                <p class="p-member__card-catch-line"><?php echo esc_html($catch_sub); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-member__card-body">
                            <p class="p-member__card-meta">
                                <?php if ($job) : ?>
                                <span class="p-member__card-job"><?php echo esc_html($job); ?></span>
                                <?php endif; ?>
                                <?php if ($year) : ?>
                                <span class="p-member__card-year"><?php echo esc_html($year); ?></span>
                                <?php endif; ?>
                            </p>
                            <p class="p-member__card-name"><?php the_title(); ?></p>
                        </div>
                    </a>
                </div>
                <?php endwhile; wp_reset_postdata(); endif; ?>

            </div>
        </div>

        <div class="p-member__footer">
            <a href="<?php echo esc_url(home_url('/staff/')); ?>" class="c-btn">VIEW MORE</a>
            <div class="p-member__nav">
                <button class="p-member__nav-btn p-member__nav-btn--prev" aria-label="前へ">
                    <img src="<?php echo esc_url(get_theme_file_uri("/images/round-arrow-black-left.svg")); ?>" alt="">
                </button>
                <button class="p-member__nav-btn p-member__nav-btn--next" aria-label="次へ">
                    <img src="<?php echo esc_url(get_theme_file_uri("/images/round-arrow-black.svg")); ?>" alt="">
                </button>
            </div>
        </div>
    </section>

    <section class="p-system">

        <div class="p-system__head">
            <p class="p-system__bg-text">BENEFITS</p>
            <div class="p-system__title-wrap">
                <h2 class="p-system__title">制度・環境を知る</h2>
                <p class="p-system__desc">
                    当社では働く従業員とそのご家族が健やかに過ごせるよう、多様な研修、福利厚生を提供しています。
                </p>
            </div>
        </div>

        <div class="p-system__list">

            <!-- 研修制度とキャリアパス -->
            <a href="<?php echo esc_url(home_url('/career/')); ?>" class="p-system__item">
                <div class="p-system__item-img-wrap">
                    <div class="p-system__item-img">
                        <img src="<?php echo esc_url(get_theme_file_uri("/images/system-career.svg")); ?>"
                            alt="研修制度とキャリアパス">
                        <p class="p-system__item-en">Traning And Career</p>
                        <span class="p-system__item-arrow" aria-hidden="true">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/round-arrow-white.svg")); ?>"
                                alt="">
                        </span>
                    </div>
                </div>
                <div class="p-system__item-body">
                    <h3 class="p-system__item-title">研修制度とキャリアパス</h3>
                    <p class="p-system__item-text">
                        個々の目標に合わせたキャリアパスを支える、豊富な研修メニューで、あなた自身の成長を強力にサポートします。
                    </p>
                </div>
            </a>

            <!-- 福利厚生 -->
            <a href="<?php echo esc_url(home_url('/benefits/')); ?>" class="p-system__item">
                <div class="p-system__item-img-wrap">
                    <div class="p-system__item-img">
                        <img src="<?php echo esc_url(get_theme_file_uri("/images/system-benefits.svg")); ?>" alt="福利厚生">
                        <p class="p-system__item-en">Employee Benefits</p>
                        <span class="p-system__item-arrow" aria-hidden="true">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/round-arrow-white.svg")); ?>"
                                alt="">
                        </span>
                    </div>
                </div>
                <div class="p-system__item-body">
                    <h3 class="p-system__item-title">福利厚生</h3>
                    <p class="p-system__item-text">
                        TETOTEの福利厚生制度は、従業員の健康と幸福を重視し、働きやすい環境を提供することを目的としています。
                    </p>
                </div>
            </a>

        </div>

    </section>

    <!-- 採用ブログ -->
    <section class="p-blog">
        <div class="p-blog__inner">
            <div class="p-blog__head">
                <div class="p-blog__head-left">
                    <div class="p-blog__title-wrap">
                        <p class="p-blog__bg-text">BLOG</p>
                        <h2 class="p-blog__title">採用ブログ</h2>
                    </div>
                    <p class="p-blog__desc">採用情報やイベント情報、社員の紹介など、<br>日々の現場の様子をご紹介します。</p>
                </div>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="p-blog__more p-blog__more--pc">
                    <span class="p-blog__more-icon"><img
                            src="<?php echo esc_url(get_theme_file_uri("/images/round-arrow-black.svg")); ?>"
                            alt=""></span>
                    <span class="p-blog__more-text">VIEW MORE</span>
                </a>
            </div>
            <?php
            $blog_query = new WP_Query([
                'post_type'      => 'post',
                'posts_per_page' => 4,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ]);
            ?>
            <?php if ($blog_query->have_posts()) : ?>
            <ul class="p-blog__list">
                <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                <li class="p-blog__item">
                    <a href="<?php the_permalink(); ?>" class="p-blog__link">
                        <div class="p-blog__img">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', ['alt' => get_the_title()]); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url(get_theme_file_uri('/images/blog01.jpg')); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="p-blog__body">
                            <span class="p-blog__tag">
                                <img src="<?php echo esc_url(get_theme_file_uri('/images/categorry.svg')); ?>" alt="" width="14" height="14">
                                <?php $cats = get_the_category(); if ($cats) echo esc_html($cats[0]->name); ?>
                            </span>
                            <p class="p-blog__item-title"><?php the_title(); ?></p>
                            <time class="p-blog__date" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y.m.d'); ?></time>
                        </div>
                    </a>
                </li>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </ul>
            <?php else : ?>
            <p>記事が投稿されていません</p>
            <?php endif; ?>
            <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="p-blog__more p-blog__more--sp">
                <span class="p-blog__more-icon"><img
                        src="<?php echo esc_url(get_theme_file_uri("/images/round-arrow-black.svg")); ?>" alt=""></span>
                <span class="p-blog__more-text">VIEW MORE</span>
            </a>
        </div>
    </section>

    <!-- 採用情報 -->
    <section class="p-recruit">
        <div class="p-recruit__inner">
            <div class="p-recruit__head">
                <p class="p-recruit__bg-text">RECRUITMENT</p>
                <div class="p-recruit__title-wrap">

                    <h2 class="p-recruit__title">採用情報</h2>
                    <p class="p-recruit__desc">募集要項（職種、業務内容、応募条件、選考フロー）とよくある質問・会社概要などをまとめています。</p>
                </div>
            </div>
            <ul class="p-recruit__list">
                <li class="p-recruit__item">
                    <a href="<?php echo esc_url(home_url('/details/')); ?>" class="p-recruit__link">
                        <span class="p-recruit__link-text">募集要項</span>
                        <span class="p-recruit__link-arrow">›</span>
                    </a>
                </li>
                <li class="p-recruit__item">
                    <a href="<?php echo esc_url(home_url('/faq/')); ?>" class="p-recruit__link">
                        <span class="p-recruit__link-text">よくある質問</span>
                        <span class="p-recruit__link-arrow">›</span>
                    </a>
                </li>
                <li class="p-recruit__item p-recruit__item--full">
                    <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="p-recruit__link">
                        <span class="p-recruit__link-text">会社概要</span>
                        <span class="p-recruit__link-arrow">›</span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

</main>
<?php get_footer(); ?>