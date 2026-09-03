<?php get_header(); ?>
<main class="l-page-main">

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <ol class="c-breadcrumb__list">
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-breadcrumb__link">TOP</a>
                </li>
                <li class="c-breadcrumb__item">CONTACT</li>
            </ol>
        </div>
    </nav>

    <!-- お問い合わせフォーム -->
    <section class="p-entry">
        <div class="p-entry__inner">
            <div class="p-entry__wrapper">

                <p class="p-entry__form-label">CONTACT FORM</p>
                <h1 class="p-entry__heading">お問い合わせ</h1>
                <p class="p-entry__desc">ご不明な点やご質問がございましたら、下記のフォームよりお問い合わせください。</p>
                <p class="p-entry__note"><span class="p-entry__required-mark">※</span>は必須項目になります。</p>

                <?php echo do_shortcode('[contact-form-7 id="2267" title="コンタクトフォーム 1"]'); ?>

            </div>
        </div>
    </section>

</main>
<?php get_footer(); ?>
