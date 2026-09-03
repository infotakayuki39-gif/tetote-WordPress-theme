<footer class="l-footer">

    <!-- CTAエリア -->
    <div class="l-footer__cta">
        <div class="l-footer__cta-inner">
            <p class="l-footer__cta-text">
                わたしたちと一緒に働く仲間を募集中です。<br>
                少数精鋭のチームで、<br>
                あなたも会社も一緒に成長していきましょう。
            </p>
            <a href="<?php echo esc_url(home_url('/entry/')); ?>" class="l-footer__cta-btn">
                ENTRY
                <span class="l-footer__cta-btn-arrow">›</span>
            </a>
        </div>
    </div>

    <!-- フッターカード -->
    <div class="l-footer__card">
        <div class="l-footer__card-inner">

            <!-- ボディ -->
            <div class="l-footer__body">
                <div class="l-footer__body-inner">

                    <!-- ロゴ（PCのみ） -->
                    <div class="l-footer__logo-wrap l-footer__logo-wrap--pc">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="l-footer__logo">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/logo-black.svg")); ?>"
                                alt="TETOTE.co.ltd RECRUITING">
                        </a>
                    </div>

                    <!-- ナビ -->
                    <nav class="l-footer__nav">
                        <ul class="l-footer__nav-list">
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/')); ?>" class="l-footer__nav-link">ホーム</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="l-footer__nav-link">TETOTEについて</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/staff/')); ?>" class="l-footer__nav-link">人を知る</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/career/')); ?>" class="l-footer__nav-link">研修制度とキャリアパス</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/benefits/')); ?>" class="l-footer__nav-link">福利厚生</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="l-footer__nav-link">採用ブログ</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/detail/')); ?>" class="l-footer__nav-link">募集要項</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/faq/')); ?>" class="l-footer__nav-link">よくある質問</a>
                            </li>
                            <li class="l-footer__nav-item">
                                <a href="<?php echo esc_url(home_url('/about-us/')); ?>" class="l-footer__nav-link">会社概要</a>
                            </li>
                        </ul>
                    </nav>

                </div>
            </div>

            <!-- ボトムバー -->
            <div class="l-footer__bottom">
                <div class="l-footer__bottom-inner">

                    <!-- SNS -->
                    <ul class="l-footer__sns">
                        <li class="l-footer__sns-item">
                            <a href="#" class="l-footer__sns-link" aria-label="Facebook">
                                <img src="<?php echo esc_url(get_theme_file_uri("/images/FACEBOOK.svg")); ?>"
                                    alt="Facebook" width="20" height="20">
                            </a>
                        </li>
                        <li class="l-footer__sns-item">
                            <a href="#" class="l-footer__sns-link" aria-label="Twitter">
                                <img src="<?php echo esc_url(get_theme_file_uri("/images/twitter.svg")); ?>"
                                    alt="Twitter" width="20" height="20">
                            </a>
                        </li>
                        <li class="l-footer__sns-item">
                            <a href="#" class="l-footer__sns-link" aria-label="YouTube">
                                <img src="<?php echo esc_url(get_theme_file_uri("/images/YouTube.svg")); ?>"
                                    alt="YouTube" width="20" height="20">
                            </a>
                        </li>
                    </ul>

                    <!-- ロゴ（SPのみ） -->
                    <div class="l-footer__logo-wrap l-footer__logo-wrap--sp">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="l-footer__logo">
                            <img src="<?php echo esc_url(get_theme_file_uri("/images/logo-black.svg")); ?>"
                                alt="TETOTE.co.ltd RECRUITING">
                        </a>
                    </div>

                    <!-- コピーライト -->
                    <small class="l-footer__copyright">
                        &copy;<?php echo wp_date("Y");?> TETOTE All Right Reserved.
                    </small>

                </div>
            </div>

        </div>
    </div>

</footer>
<?php wp_footer(); ?>
</body>

</html>
