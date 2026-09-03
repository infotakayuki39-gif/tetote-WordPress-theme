<?php get_header(); ?>
<main class="l-page-main">

    <!-- ページFV -->
    <section class="c-page-fv c-page-fv--career">
        <div class="c-page-fv__content">
            <h1 class="c-page-fv__title-en">CAREER</h1>
            <p class="c-page-fv__title-ja">研修制度とキャリアパス</p>
            <p class="c-page-fv__desc">キャリアパスを支える充実した、研修制度</p>
        </div>
    </section>

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } ?>
        </div>
    </nav>

    <!-- キャリアパス・研修制度 -->
    <section class="p-career">
        <div class="p-career__inner">

            <h2 class="p-career__heading">キャリアパスに沿った研修制度を用意</h2>

            <p class="p-career__lead">弊社では、コンサルタントのキャリアパスを、大きく4つのステージに分けています。</p>

            <figure class="p-career__path-img">
                <img src="<?php echo esc_url(get_theme_file_uri("/images/tetote-carrer-path.jpg")); ?>" alt="TETOTEでのキャリアパス図（コンサルタントの場合）">
            </figure>

            <p class="p-career__sub-lead">TETOTEは、コンサルタントのキャリアパスを支えるために、以下の独自の研修制度を設けています。</p>

            <ol class="p-career__training-list">

                <li class="p-career__training-item">
                    <h3 class="p-career__training-heading">1.ケーススタディ研修</h3>
                    <p class="p-career__training-desc">
                        TETOTEの過去のプロジェクト事例を基にしたケーススタディ研修を実施しています。<br>この研修では、実際のプロジェクトで直面する課題を解決するために、分析力、問題解決能力、プレゼンテーション能力などを実践的に習得することができます。
                    </p>
                </li>

                <li class="p-career__training-item">
                    <h3 class="p-career__training-heading">2. クライアント対応研修</h3>
                    <p class="p-career__training-desc">
                        TETOTEは、クライアントとの信頼関係構築を重視しています。<br>この研修では、クライアントとのコミュニケーションスキル、交渉スキル、プレゼンテーションスキルなどを習得し、クライアントの課題解決に貢献できるコンサルタントを育成します。
                    </p>
                </li>

                <li class="p-career__training-item">
                    <h3 class="p-career__training-heading">3. 専門知識研修</h3>
                    <p class="p-career__training-desc">
                        財務、会計、ITなど、コンサルタント業務に必要な専門知識を習得するための研修を実施しています。<br>TETOTEは、幅広い分野の知識を持つコンサルタントを育成し、クライアントに最適なソリューションを提供できるようにしています。
                    </p>
                </li>

                <li class="p-career__training-item">
                    <h3 class="p-career__training-heading">4. マネジメント研修</h3>
                    <p class="p-career__training-desc">
                        プロジェクトマネジメント、リーダーシップ、チームビルディングなど、マネジメントスキルを習得するための研修を実施しています。<br>TETOTEは、将来的にマネジメント層を担うコンサルタントを育成し、組織全体の成長を促進しています。
                    </p>
                </li>

                <li class="p-career__training-item">
                    <h3 class="p-career__training-heading">5. 外部研修</h3>
                    <p class="p-career__training-desc">
                        社外で実施される研修にも積極的に参加することができます。<br>TETOTEは、最新の知識やスキルを習得し、常に成長し続けるコンサルタントを育成します。</p>
                </li>

            </ol>

        </div>
    </section>

</main>
<?php get_footer(); ?>