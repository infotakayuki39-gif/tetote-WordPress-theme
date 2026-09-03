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

                <li class="p-staff__item">
                    <a href="<?php echo esc_url(home_url('/staff-detail/')); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/member01.jpg')); ?>" alt="西村 優">
                            <div class="p-staff__card-catch">
                                <span class="p-staff__card-catch-line">「あなたが担当で良かった」</span>
                                <span class="p-staff__card-catch-line">この一言が、最高のやりがい</span>
                            </div>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <span class="p-staff__card-job">コンサルタント</span>
                                <span class="p-staff__card-year">2011年入社</span>
                            </p>
                            <p class="p-staff__card-name">西村 優</p>
                        </div>
                    </a>
                </li>

                <li class="p-staff__item">
                    <a href="<?php echo esc_url(home_url('/staff-detail-02/')); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/member02.jpg')); ?>" alt="橋本 拓也">
                            <div class="p-staff__card-catch">
                                <span class="p-staff__card-catch-line">全力で考えぬける環境</span>
                                <span class="p-staff__card-catch-line">試練の数だけ強くなれました</span>
                            </div>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <span class="p-staff__card-job">コンサルタント</span>
                                <span class="p-staff__card-year">2015年入社</span>
                            </p>
                            <p class="p-staff__card-name">橋本 拓也</p>
                        </div>
                    </a>
                </li>

                <li class="p-staff__item">
                    <a href="<?php echo esc_url(home_url('/staff-detail-03/')); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/member03.jpg')); ?>" alt="青木 美月">
                            <div class="p-staff__card-catch">
                                <span class="p-staff__card-catch-line">お客様も知らない課題を</span>
                                <span class="p-staff__card-catch-line">一緒に探し出す醍醐味</span>
                            </div>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <span class="p-staff__card-job">ソリューション営業</span>
                                <span class="p-staff__card-year">2017年入社</span>
                            </p>
                            <p class="p-staff__card-name">青木 美月</p>
                        </div>
                    </a>
                </li>

                <li class="p-staff__item">
                    <a href="<?php echo esc_url(home_url('/staff-detail-04/')); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/member04.jpg')); ?>" alt="高橋 智">
                            <div class="p-staff__card-catch">
                                <span class="p-staff__card-catch-line">ビジネスの課題を</span>
                                <span class="p-staff__card-catch-line">データで解決する醍醐味</span>
                            </div>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <span class="p-staff__card-job">データサイエンティスト</span>
                                <span class="p-staff__card-year">2002年入社</span>
                            </p>
                            <p class="p-staff__card-name">高橋 智</p>
                        </div>
                    </a>
                </li>

                <li class="p-staff__item">
                    <a href="<?php echo esc_url(home_url('/staff-detail-05/')); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/member05.jpg')); ?>" alt="高田 凛">
                            <div class="p-staff__card-catch">
                                <span class="p-staff__card-catch-line">どんな難解な案件も</span>
                                <span class="p-staff__card-catch-line">チームで突破できる強い連携</span>
                            </div>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <span class="p-staff__card-job">コンサルタント</span>
                                <span class="p-staff__card-year">2006年入社</span>
                            </p>
                            <p class="p-staff__card-name">高田 凛</p>
                        </div>
                    </a>
                </li>

                <li class="p-staff__item">
                    <a href="<?php echo esc_url(home_url('/staff-detail-06/')); ?>" class="p-staff__card">
                        <div class="p-staff__card-img">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/member06.jpg')); ?>" alt="橘 光">
                            <div class="p-staff__card-catch">
                                <span class="p-staff__card-catch-line">お客様と一緒に開発</span>
                                <span class="p-staff__card-catch-line">豊富なプライム案件が魅力です</span>
                            </div>
                        </div>
                        <div class="p-staff__card-body">
                            <p class="p-staff__card-meta">
                                <span class="p-staff__card-job">システム事業部課長</span>
                                <span class="p-staff__card-year">2007年入社</span>
                            </p>
                            <p class="p-staff__card-name">橘 光</p>
                        </div>
                    </a>
                </li>

            </ul>
        </div>
    </section>

</main>
<?php get_footer(); ?>
