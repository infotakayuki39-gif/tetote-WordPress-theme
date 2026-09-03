<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="l-header <?php echo !is_front_page() ? 'l-header--page' : ''; ?>">
        <div class="l-header__inner">

            <!-- ロゴ -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="l-header__logo">
                <img class="l-header__logo-white"
                    src="<?php echo esc_url(get_theme_file_uri("/images/logo-white.svg")); ?>"
                    alt="TETOTE.co.ltd RECRUITING">
                <img class="l-header__logo-black"
                    src="<?php echo esc_url(get_theme_file_uri("/images/logo-black.svg")); ?>"
                    alt="TETOTE.co.ltd RECRUITING">
            </a>

            <!-- CTAボタン -->
            <div class="l-header__cta">
                <a href="<?php echo esc_url(home_url('/detail/')); ?>" class="l-header__btn l-header__btn--black">募集要項</a>
                <a href="<?php echo esc_url(home_url('/entry/')); ?>" class="l-header__btn l-header__btn--gold">ENTRY</a>
            </div>

            <!-- ハンバーガー -->
            <button class="l-header__hamburger" id="js-hamburger" aria-expanded="false" aria-controls="js-global-menu"
                aria-label="メニューを開く" type="button">
                <span class="l-header__hamburger-line"></span>
                <span class="l-header__hamburger-line"></span>
                <span class="l-header__hamburger-line"></span>
                <span class="l-header__hamburger-text">MENU</span>
            </button>

        </div>
    </header>

    <div class="l-hamburger-menu" id="js-global-menu" aria-hidden="true">
    <div class="l-hamburger-menu__inner">

        <!-- 左：ロゴエリア（PC用） -->
        <div class="l-hamburger-menu__logo-area">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="l-hamburger-menu__logo">
                <img src="<?php echo esc_url(get_theme_file_uri("/images/logo-black.svg")); ?>" alt="TETOTE.co.ltd RECRUITING">
            </a>
        </div>

        <!-- 右：ナビエリア -->
        <nav class="l-hamburger-menu__nav">
            <ul class="l-hamburger-menu__list">
                <li class="l-hamburger-menu__item">
                    <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="l-hamburger-menu__link">
                        <span class="l-hamburger-menu__link-en">ABOUT US</span>
                        <span class="l-hamburger-menu__link-ja">TETOTEについて</span>
                    </a>
                </li>
                <li class="l-hamburger-menu__item">
                    <a href="<?php echo esc_url(home_url('/staff/')); ?>" class="l-hamburger-menu__link">
                        <span class="l-hamburger-menu__link-en">STAFF</span>
                        <span class="l-hamburger-menu__link-ja">社員について</span>
                    </a>
                </li>
                <li class="l-hamburger-menu__item">
                    <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="l-hamburger-menu__link">
                        <span class="l-hamburger-menu__link-en">BLOG</span>
                        <span class="l-hamburger-menu__link-ja">採用ブログ</span>
                    </a>
                </li>
                <li class="l-hamburger-menu__item">
                    <a href="<?php echo esc_url(home_url('/benefits/')); ?>" class="l-hamburger-menu__link">
                        <span class="l-hamburger-menu__link-en">BENEFITS</span>
                        <span class="l-hamburger-menu__link-ja">福利厚生について</span>
                    </a>
                </li>
                <li class="l-hamburger-menu__item">
                    <a href="<?php echo esc_url(home_url('/career/')); ?>" class="l-hamburger-menu__link">
                        <span class="l-hamburger-menu__link-en">CAREER</span>
                        <span class="l-hamburger-menu__link-ja">研修制度とキャリアパス</span>
                    </a>
                </li>
                <li class="l-hamburger-menu__item">
                    <a href="<?php echo esc_url(home_url('/faq/')); ?>" class="l-hamburger-menu__link">
                        <span class="l-hamburger-menu__link-en">FAQ</span>
                        <span class="l-hamburger-menu__link-ja">よくある質問</span>
                    </a>
                </li>
            </ul>

            <!-- ボタン -->
            <div class="l-hamburger-menu__cta">
                <a href="<?php echo esc_url(home_url('/detail/')); ?>" class="l-hamburger-menu__btn l-hamburger-menu__btn--black">募集要項</a>
                <a href="<?php echo esc_url(home_url('/entry/')); ?>" class="l-hamburger-menu__btn l-hamburger-menu__btn--gold">ENTRY</a>
            </div>
        </nav>

    </div>
    </div>
