<?php get_header(); ?>
<main class="l-page-main">

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } else { ?>
            <ol class="c-breadcrumb__list">
                <li class="c-breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="c-breadcrumb__link">TOP</a>
                </li>
                <li class="c-breadcrumb__item">ENTRY</li>
            </ol>
            <?php } ?>
        </div>
    </nav>

    <!-- サンクスメッセージ -->
    <section class="p-entry">
        <div class="p-entry__inner p-entry-thanks__inner">
            <div class="p-entry__wrapper p-entry-thanks__wrapper">
                <div class="p-entry-thanks">
                    <h1 class="p-entry-thanks__heading">送信ありがとうございました。</h1>
                    <p class="p-entry-thanks__desc">3営業日以内に人事担当者より連絡させていただきます。</p>
                </div>
            </div>
        </div>
    </section>

</main>
<?php get_footer(); ?>
