<?php get_header(); ?>
<main class="l-page-main">

    <!-- ページFV -->
    <section class="c-page-fv c-page-fv--details">
        <div class="c-page-fv__content">
            <h1 class="c-page-fv__title-en">DETAILS</h1>
            <p class="c-page-fv__title-ja">募集要項</p>
            <p class="c-page-fv__desc">TETOTEは幅広く仲間を募集しています。</p>
        </div>
    </section>

    <!-- パンくず -->
    <nav class="c-breadcrumb" aria-label="パンくずリスト">
        <div class="c-breadcrumb__inner">
            <?php if (function_exists('bcn_display')) { bcn_display(); } ?>
        </div>
    </nav>

    <!-- 募集要項ヘッダー・職種ナビ -->
    <section class="p-details">
        <div class="p-details__inner">
            <h2 class="p-details__heading">あなたが輝ける場所が、ここにはある</h2>
            <p class="p-details__lead">TETOTEでは、コンサルタントを中心に、様々な職種を募集しています。</p>
            <nav aria-label="職種ナビゲーション">
                <ul class="p-details__job-list">
                    <li class="p-details__job-item--first"><a href="#consultant" class="p-details__job-link">コンサルタント</a>
                    </li>
                    <li><a href="#solution-sales" class="p-details__job-link">ソリューション営業</a></li>
                    <li><a href="#system-engineer" class="p-details__job-link">システムエンジニア</a></li>
                </ul>
            </nav>
        </div>
    </section>

    <!-- 募集要項テーブル -->
    <section class="p-requirements">
        <div class="p-requirements__inner">

            <!-- コンサルタント -->
            <div class="p-requirements__block" id="consultant">
                <h2 class="p-requirements__heading">募集要項-コンサルタント</h2>
                <dl class="p-requirements__table">
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">職種名</dt>
                        <dd class="p-requirements__desc">コンサルタント</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">雇用形態</dt>
                        <dd class="p-requirements__desc">正社員</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">業務内容</dt>
                        <dd class="p-requirements__desc">クライアントの課題解決のためのコンサルティング業務</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">就業時間</dt>
                        <dd class="p-requirements__desc">9:00〜18:00（フレックスタイム制）</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">給与</dt>
                        <dd class="p-requirements__desc">年収500万円〜（経験・能力による）</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">勤務地</dt>
                        <dd class="p-requirements__desc">東京、大阪、名古屋</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">転勤の有無</dt>
                        <dd class="p-requirements__desc">あり</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">休日休暇</dt>
                        <dd class="p-requirements__desc">土日祝日、年末年始、夏季休暇</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">選考について</dt>
                        <dd class="p-requirements__desc">書類選考、面接</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">採用人数</dt>
                        <dd class="p-requirements__desc">若干名</dd>
                    </div>
                </dl>
            </div>

            <!-- ソリューション営業 -->
            <div class="p-requirements__block" id="solution-sales">
                <h2 class="p-requirements__heading">募集要項-ソリューション営業</h2>
                <dl class="p-requirements__table">
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">職種名</dt>
                        <dd class="p-requirements__desc">ソリューション営業</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">雇用形態</dt>
                        <dd class="p-requirements__desc">正社員</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">業務内容</dt>
                        <dd class="p-requirements__desc">顧客の課題解決のためのソリューション提案、販売</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">就業時間</dt>
                        <dd class="p-requirements__desc">9:00〜18:00（フレックスタイム制）</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">給与</dt>
                        <dd class="p-requirements__desc">年収500万円〜（経験・能力による）</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">勤務地</dt>
                        <dd class="p-requirements__desc">東京、大阪、名古屋</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">転勤の有無</dt>
                        <dd class="p-requirements__desc">あり</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">休日休暇</dt>
                        <dd class="p-requirements__desc">土日祝日、年末年始、夏季休暇</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">選考について</dt>
                        <dd class="p-requirements__desc">書類選考、面接</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">採用人数</dt>
                        <dd class="p-requirements__desc">若干名</dd>
                    </div>
                </dl>
            </div>

            <!-- システムエンジニア -->
            <div class="p-requirements__block" id="system-engineer">
                <h2 class="p-requirements__heading">募集要項-システムエンジニア</h2>
                <dl class="p-requirements__table">
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">職種名</dt>
                        <dd class="p-requirements__desc">システムエンジニア</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">雇用形態</dt>
                        <dd class="p-requirements__desc">正社員</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">業務内容</dt>
                        <dd class="p-requirements__desc">システム開発、インフラ構築、データ分析など</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">就業時間</dt>
                        <dd class="p-requirements__desc">9:00〜18:00（フレックスタイム制）</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">給与</dt>
                        <dd class="p-requirements__desc">年収500万円〜（経験・能力による）</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">勤務地</dt>
                        <dd class="p-requirements__desc">東京、大阪、名古屋</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">転勤の有無</dt>
                        <dd class="p-requirements__desc">あり</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">休日休暇</dt>
                        <dd class="p-requirements__desc">土日祝日、年末年始、夏季休暇</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">選考について</dt>
                        <dd class="p-requirements__desc">書類選考、面接</dd>
                    </div>
                    <div class="p-requirements__row">
                        <dt class="p-requirements__term">採用人数</dt>
                        <dd class="p-requirements__desc">若干名</dd>
                    </div>
                </dl>
            </div>

        </div>
    </section>

</main>
<?php get_footer(); ?>