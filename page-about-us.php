<?php get_header(); ?>
<main class="l-page-main">

    <!-- ページFV -->
    <section class="c-page-fv c-page-fv--about">
        <div class="c-page-fv__content">
            <h1 class="c-page-fv__title-en">ABOUT US</h1>
            <p class="c-page-fv__title-ja">TETOTEについて</p>
            <p class="c-page-fv__desc">私たちの理念を紹介をします。</p>
        </div>
    </section>

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } ?>
        </div>
    </nav>



    <!-- VALUE -->
    <section class="p-value">
        <div class="p-value__inner">
            <h2 class="p-value__heading">私達が大切にしていること</h2>
            <ol class="p-value__list">
                <li class="p-value__item">
                    <div class="p-value__item-header">
                        <span class="p-value__item-num">1</span>
                        <h3 class="p-value__item-title">飽くなき探求心で、革新を創り出す</h3>
                    </div>
                    <p class="p-value__item-desc">
                        100年を超える歴史を誇りながらも、常に挑戦し続ける気概を忘れずに、未来を切り開くソリューションを提供し続けます。変化を恐れず、最新技術やトレンドを積極的に研究し、お客様のニーズを超える価値を生み出すことに情熱を燃やしています。
                    </p>
                </li>
                <li class="p-value__item">
                    <div class="p-value__item-header">
                        <span class="p-value__item-num">2</span>
                        <h3 class="p-value__item-title">デジタル技術の力で、未来を加速させる</h3>
                    </div>
                    <p class="p-value__item-desc">
                        ITコンサルタント会社として、業務効率化やイノベーション創出に貢献するために、デジタル技術を活用した最適なソリューションを提案します。自動化、データ分析、AIなどの技術を駆使し、お客様のビジネスを革新し、未来への飛躍を力強くサポートします。
                    </p>
                </li>
                <li class="p-value__item">
                    <div class="p-value__item-header">
                        <span class="p-value__item-num">3</span>
                        <h3 class="p-value__item-title">人材こそが、未来への鍵</h3>
                    </div>
                    <p class="p-value__item-desc">
                        従業員一人ひとりが、高い専門性と人間性を兼ね備えた人材であることが、お客様への最高のサービスにつながると確信しています。個々の能力やキャリア目標に合わせた育成プログラムや、多様な経験を積む機会を提供することで、成長を支援します。
                    </p>
                </li>
                <li class="p-value__item">
                    <div class="p-value__item-header">
                        <span class="p-value__item-num">4</span>
                        <h3 class="p-value__item-title">未経験者も歓迎！情熱と意欲があれば、誰でも活躍できる</h3>
                    </div>
                    <p class="p-value__item-desc">
                        IT業界未経験の方でも、熱意と向上心があれば、当社で活躍できるチャンスがあります。研修やOJTを通じて、必要な知識やスキルを丁寧に習得し、即戦力となる人材へと育成します。先輩社員によるサポート体制も充実しているので、安心してスキルアップを目指せます。
                    </p>
                </li>
                <li class="p-value__item">
                    <div class="p-value__item-header">
                        <span class="p-value__item-num">5</span>
                        <h3 class="p-value__item-title">働きがいと充実感あふれる環境</h3>
                    </div>
                    <p class="p-value__item-desc">
                        ワークライフバランスを重視し、従業員が働きがいと充実感を感じられる環境づくりに積極的に取り組んでいます。充実した福利厚生制度や、多様な働き方を可能にする制度を導入し、個々のライフスタイルに合わせた働き方を支援します。
                    </p>
                </li>
            </ol>
        </div>
    </section>

    <!-- 代表メッセージ -->
    <section class="p-mission">
        <div class="p-mission__inner">
            <h2 class="p-mission__heading">代表メッセージ</h2>
            <div class="p-mission__body">
                <div class="p-mission__img-wrap">
                    <img src="<?php echo esc_url(get_theme_file_uri("/images/ceo01.jpg")); ?>" alt="代表取締役 田中浩二郎" class="p-mission__img">
                </div>
                <div class="p-mission__content">
                    <p class="p-mission__catch">
                        あなたがやりたいこと<br>
                        それを全力でサポートできる、<br>
                        それがTETOTEの強みです。
                    </p>
                    <div class="p-mission__text">
                        <p>TETOTEは、ITコンサルティングとコンサル導入企業への営業を専門とする会社です。設立以来、私たちは「お客様の課題解決に真摯に取り組み、共に成長する」という理念を掲げ、お客様とパートナーと共に歩んできました。
                        </p>
                        <p>お客様のニーズを深く理解し、最適なソリューションを提供することで、数多くの課題解決を支援してきました。その結果、お客様との深い信頼関係を築き、共に成長することができています。</p>
                        <p>TETOTEは、個々の能力や個性を尊重し、多様な人材が活躍できる環境づくりに力を入れています。年齢、性別、国籍、経験などに関係なく、意欲と向上心のある人材を歓迎します。</p>
                    </div>
                    <p class="p-mission__closing">私たちと共に、未来を創造していきましょう。</p>
                    <div class="p-mission__name">
                        <img src="<?php echo esc_url(get_theme_file_uri("/images/ceo-name.svg")); ?>" alt="田中浩二郎">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 事業紹介 -->
    <section class="p-business">
        <div class="p-business__inner">
            <div class="p-business__header">
                <h2 class="p-business__heading">事業紹介</h2>
                <p class="p-business__lead">TETOTEの主力事業である「コンサルティング」以外に、新規に取り組んでいる事業をいくつか紹介させていただきます。</p>
            </div>
            <ul class="p-business__list">
                <li class="p-business__item p-business__item--consulting">
                    <div class="p-business__item-img-wrap">
                        <img src="<?php echo esc_url(get_theme_file_uri("/images/consulting01.jpg")); ?>" alt="コンサルティング事業" class="p-business__item-img">
                    </div>
                    <div class="p-business__item-content">
                        <h3 class="p-business__item-title">コンサルティング事業</h3>
                        <p class="p-business__item-sub">お客様と伴走し、売上に直接貢献できる</p>
                        <p class="p-business__item-desc">
                            営業との連携で、人と組織の成長・変革に向けた計画立案・サービス実施、さらにフォローまで。コンサルタントとして一気通貫で携わります。</p>
                    </div>
                </li>
                <li class="p-business__item p-business__item--solution">
                    <div class="p-business__item-img-wrap">
                        <img src="<?php echo esc_url(get_theme_file_uri("/images/solution-sales01.jpg")); ?>" alt="ソリューション営業事業" class="p-business__item-img">
                    </div>
                    <div class="p-business__item-content">
                        <h3 class="p-business__item-title">ソリューション営業事業</h3>
                        <p class="p-business__item-sub">お客様の課題を見つけ出し、必要な施策を提案する</p>
                        <p class="p-business__item-desc">お客様が抱える課題へ、ヒアリングベースで提案型営業を行い、コンサルタントとの連携で課題解決を目指します。</p>
                    </div>
                </li>
                <li class="p-business__item p-business__item--system">
                    <div class="p-business__item-img-wrap">
                        <img src="<?php echo esc_url(get_theme_file_uri("/images/desiner01.jpg")); ?>" alt="業務系システム開発事業" class="p-business__item-img">
                    </div>
                    <div class="p-business__item-content">
                        <h3 class="p-business__item-title">業務系システム開発事業</h3>
                        <p class="p-business__item-sub">お客様の課題解決を強力にサポートするシステムを設計する</p>
                        <p class="p-business__item-desc">
                            基本設計書に従って開発とテストを実施し、本番稼働をサポート。企画から運用までの全工程を通じて包括的なアプローチで、安定した運用と迅速な対応を保証します。</p>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- 会社概要 -->
    <section class="p-company">
        <div class="p-company__inner">
            <h2 class="p-company__heading">会社概要</h2>
            <dl class="p-company__table">
                <div class="p-company__row">
                    <dt class="p-company__label">会社名</dt>
                    <dd class="p-company__value">TETOTE株式会社</dd>
                </div>
                <div class="p-company__row">
                    <dt class="p-company__label">所在地</dt>
                    <dd class="p-company__value">〒100-0001 東京都千代田区千代田 1-1-1</dd>
                </div>
                <div class="p-company__row">
                    <dt class="p-company__label">代表者名</dt>
                    <dd class="p-company__value">田中 浩二郎（代表取締役）</dd>
                </div>
                <div class="p-company__row">
                    <dt class="p-company__label">事業内容</dt>
                    <dd class="p-company__value">
                        <ul class="p-company__list">
                            <li>ITコンサルティング</li>
                            <li>コンサル導入企業への営業</li>
                        </ul>
                    </dd>
                </div>
                <div class="p-company__row">
                    <dt class="p-company__label">電話番号</dt>
                    <dd class="p-company__value">03-1234-5678</dd>
                </div>
                <div class="p-company__row">
                    <dt class="p-company__label">ウェブサイトURL</dt>
                    <dd class="p-company__value">https://tetote.co.jp</dd>
                </div>
                <div class="p-company__row">
                    <dt class="p-company__label">メールアドレス</dt>
                    <dd class="p-company__value">tetote@tetote.co.jp</dd>
                </div>
                <div class="p-company__row">
                    <dt class="p-company__label">設立年月</dt>
                    <dd class="p-company__value">1923年4月1日</dd>
                </div>
            </dl>
        </div>
    </section>

</main>
<?php get_footer(); ?>