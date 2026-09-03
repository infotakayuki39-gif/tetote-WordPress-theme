<?php get_header(); ?>
<main class="l-page-main">

    <!-- ページFV -->
    <section class="c-page-fv c-page-fv--faq">
        <div class="c-page-fv__content">
            <h1 class="c-page-fv__title-en">FAQ</h1>
            <p class="c-page-fv__title-ja">よくある質問</p>
            <p class="c-page-fv__desc">皆様からよく頂くご質問にお答えします。</p>
        </div>
    </section>

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } ?>
        </div>
    </nav>

    <!-- FAQ コンテンツ -->
    <section class="p-faq">
        <div class="p-faq__inner">

            <!-- カテゴリナビ -->
            <nav aria-label="FAQカテゴリ">
                <ul class="p-faq__nav-list">
                    <li><a href="#apply" class="p-faq__nav-link">応募・選考について</a></li>
                    <li><a href="#career" class="p-faq__nav-link">キャリアについて</a></li>
                    <li><a href="#benefits" class="p-faq__nav-link">福利厚生について</a></li>
                </ul>
            </nav>

            <!-- 応募・選考について -->
            <div class="p-faq__group" id="apply">
                <h2 class="p-faq__heading">応募・選考について</h2>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">応募資格はありますか？</span>
                    </summary>
                    <p class="p-faq__answer">特定の資格や経験は問いません。業界未経験の方や第二新卒の方も大歓迎です。意欲とコミュニケーション能力を重視しています。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">応募方法は？</span>
                    </summary>
                    <p class="p-faq__answer">弊社採用サイトからエントリーしてください。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">選考フローは？</span>
                    </summary>
                    <p class="p-faq__answer">書類選考 → 一次面接（人事担当者） → 最終面接（マネージャー） → 内定の流れになります。状況によって面接回数が変わる場合があります。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">選考にかかる時間は？</span>
                    </summary>
                    <p class="p-faq__answer">応募から内定まで約2〜4週間を目安としています。お急ぎの場合はエントリー時にご相談ください。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">面接では何を聞かれますか？</span>
                    </summary>
                    <p class="p-faq__answer">志望動機やこれまでのご経験、今後のキャリアプランについてお聞きします。特別な準備は必要ありませんので、ありのままをお話しください。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">面接官はどんな人ですか？</span>
                    </summary>
                    <p class="p-faq__answer">一次面接は人事担当者、最終面接は現場のマネージャーが担当します。和やかな雰囲気で行いますので、リラックスしてお越しください。</p>
                </details>
            </div>

            <!-- キャリアについて -->
            <div class="p-faq__group" id="career">
                <h2 class="p-faq__heading">キャリアについて</h2>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">自分の希望するキャリアパスに進むことはできますか？</span>
                    </summary>
                    <p class="p-faq__answer">定期的なキャリア面談を通じて、ご希望のキャリアパスを上司と一緒に考えます。専門性を高めるルートとマネジメントを目指すルートの両方をご用意しています。
                    </p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">転勤はありますか？</span>
                    </summary>
                    <p class="p-faq__answer">業務の必要に応じて、転勤が発生する場合があります。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">転勤の希望は出せますか？</span>
                    </summary>
                    <p class="p-faq__answer">転勤の希望は面談時にお伝えいただけます。家庭の事情や個人の状況をできる限り考慮した上で判断しています。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">ワークライフバランスは？</span>
                    </summary>
                    <p class="p-faq__answer">残業を最小限に抑えることを推進しており、フレックスタイム制度を活用しています。有給休暇の取得も積極的に奨励しています。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">具体的にはどのような制度がありますか？</span>
                    </summary>
                    <p class="p-faq__answer">フレックスタイム制、在宅勤務制度、育児・介護休暇、慶弔休暇、リフレッシュ休暇などを整備しています。詳しくは福利厚生ページをご覧ください。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">育児休暇制度はありますか？</span>
                    </summary>
                    <p class="p-faq__answer">育児休業制度を整備しており、男性社員の取得実績もあります。復職後も柔軟な働き方ができるようサポートしています。</p>
                </details>
            </div>

            <!-- 福利厚生について -->
            <div class="p-faq__group" id="benefits">
                <h2 class="p-faq__heading">福利厚生について</h2>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">どのような福利厚生制度がありますか？</span>
                    </summary>
                    <p class="p-faq__answer">健康保険・厚生年金・雇用保険・労災保険の各種社会保険のほか、交通費支給、財形貯蓄、資格取得支援、部活動補助など充実した制度を設けています。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">財形貯蓄制度の内容は？</span>
                    </summary>
                    <p class="p-faq__answer">財形貯蓄を支援する制度です。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">社内イベントの内容は？</span>
                    </summary>
                    <p class="p-faq__answer">季節ごとの懇親会や忘年会・新年会、社員旅行などを実施しています。部署の垣根を越えた交流の機会を大切にしています。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">部活動について教えてください。</span>
                    </summary>
                    <p class="p-faq__answer">サッカー、テニス、バドミントン、読書など様々な部活動があり、会社から活動補助金が支給されます。新しい部活動の立ち上げも歓迎しています。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">資格取得支援制度はいくら補助が出ますか？</span>
                    </summary>
                    <p class="p-faq__answer">取得した資格の種類や難易度に応じて、最大5万円の補助金が支給されます。業務に関連する資格を中心に、幅広く対応しています。</p>
                </details>

                <details class="p-faq__item">
                    <summary class="p-faq__question">
                        <span class="p-faq__q-mark">Q</span>
                        <span class="p-faq__q-text">年次有給休暇について教えてください</span>
                    </summary>
                    <p class="p-faq__answer">入社初年度から10日間付与され、勤続年数に応じて最大20日間まで増加します。計画的な取得を推奨しており、取得率の向上に取り組んでいます。</p>
                </details>
            </div>

        </div>
    </section>

</main>
<?php get_footer(); ?>