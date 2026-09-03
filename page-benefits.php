<?php get_header(); ?>
<main class="l-page-main">

    <!-- ページFV -->
    <section class="c-page-fv c-page-fv--benefits">
        <div class="c-page-fv__content">
            <h1 class="c-page-fv__title-en">BENEFITS</h1>
            <p class="c-page-fv__title-ja">福利厚生について</p>
            <p class="c-page-fv__desc">充実した福利厚生制度を設けています。</p>
        </div>
    </section>

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } ?>
        </div>
    </nav>

    <!-- 各種制度 -->
    <section class="p-benefits-items">
        <div class="p-benefits-items__inner">
            <h2 class="p-benefits-items__heading">各種制度</h2>
            <dl class="p-benefits-items__list">

                <div class="p-benefits-items__row">
                    <dt class="p-benefits-items__term">手当</dt>
                    <dd class="p-benefits-items__desc">
                        <ul class="p-benefits-items__desc-list">
                            <li>通勤手当（上限月5万円）</li>
                            <li>時間外割増手当</li>
                            <li>役職手当</li>
                            <li>退職金</li>
                        </ul>
                    </dd>
                </div>

                <div class="p-benefits-items__row">
                    <dt class="p-benefits-items__term">制度</dt>
                    <dd class="p-benefits-items__desc">財形貯蓄</dd>
                </div>

                <div class="p-benefits-items__row">
                    <dt class="p-benefits-items__term">保険</dt>
                    <dd class="p-benefits-items__desc">社会保険完備</dd>
                </div>

                <div class="p-benefits-items__row">
                    <dt class="p-benefits-items__term">施設</dt>
                    <dd class="p-benefits-items__desc">
                        <ul class="p-benefits-items__desc-list">
                            <li>社員向けジム</li>
                            <li>社内託児所</li>
                        </ul>
                    </dd>
                </div>

                <div class="p-benefits-items__row">
                    <dt class="p-benefits-items__term">休暇・休日</dt>
                    <dd class="p-benefits-items__desc">
                        <ul class="p-benefits-items__desc-list">
                            <li>完全週休2日制</li>
                            <li>年次有給休暇（初年度10日／年度途中入社は比例付与）</li>
                            <li>年末年始休暇（12月29日〜1月3日：6日間）</li>
                            <li>夏季休暇（6月〜9月中：5日間）</li>
                            <li>慶弔休暇</li>
                            <li>産前産後休暇</li>
                            <li>リフレッシュ休暇（3年勤続で5日／以降5年勤続ごとに5日支給）</li>
                        </ul>
                    </dd>
                </div>

            </dl>
        </div>
    </section>

    <!-- 制度利用者の声 -->
    <section class="p-benefits-voice">
        <div class="p-benefits-voice__inner">
            <h2 class="p-benefits-voice__heading">制度利用者の声</h2>
            <div class="p-benefits-voice__cards">

                <article class="p-benefits-voice__card">
                    <p class="p-benefits-voice__year">2013年入社</p>
                    <p class="p-benefits-voice__name">堀内 優</p>
                    <p class="p-benefits-voice__text">
                        資格取得のための費用を会社が負担してくれる制度を利用して、念願の応用技術者資格を取得できました。<br>この制度は、自己啓発を支援してくれるので、とても助かります。今後は、さらにスキルアップを目指して、他の資格も取得していきたいと思っています。<br>会社が成長を支援してくれるので、安心して仕事に取り組むことができます。
                    </p>
                </article>

                <article class="p-benefits-voice__card">
                    <p class="p-benefits-voice__year">2015年入社</p>
                    <p class="p-benefits-voice__name">神凪 理沙</p>
                    <p class="p-benefits-voice__text">
                        出産後、育休を取得して、現在は短時間勤務で働いています。会社が育児に理解があるので、安心して仕事に集中できます。<br>特に、社内託児所があるので、子供を預けながら安心して働けるのは助かります。また、短時間勤務制度も充実しているので、自分のペースで仕事復帰することができました。<br>今後は、子供の成長に合わせて、勤務時間を調整しながら、長く働き続けたいと思っています。
                    </p>
                </article>

            </div>

            <figure class="p-benefits-voice__photo">
                <img src="<?php echo esc_url(get_theme_file_uri("/images/benefits-user1.jpg")); ?>" alt="制度を活用して働く社員たち">
            </figure>
        </div>
    </section>

</main>
<?php get_footer(); ?>