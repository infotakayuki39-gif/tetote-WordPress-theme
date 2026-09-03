<?php get_header(); ?>
<main class="l-page-main">

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } ?>
        </div>
    </nav>

    <!-- エントリーフォーム -->
    <section class="p-entry">
        <div class="p-entry__inner">
            <div class="p-entry__wrapper">

                <p class="p-entry__form-label">ENTRY FORM</p>
                <h1 class="p-entry__heading">
                    <span class="p-entry__heading-gold">新卒・中途採用</span>エントリーフォーム
                </h1>
                <p class="p-entry__desc">当社へ入社ご希望の方は、下記の送信フォームより送信して下さい。</p>
                <p class="p-entry__note"><span class="p-entry__required-mark">※</span>は必須項目になります。</p>


                <?php echo do_shortcode('[contact-form-7 id="5b67583" title="エントリーフォーム"]'); ?>
            </div>
        </div>
    </section>

</main>
<?php get_footer(); ?>