<?php
function my_setup()
{
    add_theme_support('post-thumbnails'); // アイキャッチ画像を有効化
    add_theme_support('automatic-feed-links'); // 投稿とコメントのRSSフィードのリンクを有効化
    add_theme_support('title-tag'); // titleタグ自動生成
    add_theme_support('html5', array( // HTML5による出力
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'my_setup');

/* CSSとJavaScriptの読み込み（Swiperはビルド済みファイルに同梱済みのため追加読み込み不要） */
function my_script_init() {
    wp_enqueue_style(
    'swiper-css',
    get_theme_file_uri('/css/swiper-bundle.min.css'),
    [],
    '12.2.0'
);

    wp_enqueue_script(
        'main-js',
        get_theme_file_uri('/js/script.js'),
        [],
        '1.0.1',
        true
    );
    wp_enqueue_style(
        'style-css',
        get_theme_file_uri('/css/style.css'),
        [],
        '1.0.1'
    );
}
add_action('wp_enqueue_scripts', 'my_script_init');

/* Webフォント（Google Fonts）の読み込み */
function my_enqueue_fonts() {
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Poppins:wght@400;500;700&family=Viga&display=swap',
        [],
        null
    );
}
add_action('wp_enqueue_scripts', 'my_enqueue_fonts');

/* Webフォント用の preconnect 出力 */
function my_preconnect_fonts($hints, $relation_type) {
    if ('preconnect' === $relation_type) {
        $hints[] = ['href' => 'https://fonts.googleapis.com'];
        $hints[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous'];
    }
    return $hints;
}
add_filter('wp_resource_hints', 'my_preconnect_fonts', 10, 2);

/* スタッフアーカイブの表示件数 */
function custom_posts_per_page($query)
{
    if (!is_admin() && $query->is_main_query()) {
        if (is_post_type_archive('staff')) {
            $query->set('posts_per_page', 6);
        }
    }
}
add_action('pre_get_posts', 'custom_posts_per_page');

/* CF7 送信後リダイレクト（on_sent_ok は v5.4 で廃止のため JS イベントで対応） */
add_action('wp_footer', function () {
    if (!is_page('entry')) {
        return;
    }
    ?>
<script>
document.addEventListener('wpcf7mailsent', function() {
    location.href = '/entry-thanks/';
}, false);
</script>
<?php
});

/* reCAPTCHA はフォームページのみ読み込む（CF7 は優先度20で全ページに読み込むため、それより後に外す） */
add_action('wp_enqueue_scripts', function () {
    if (!is_page(['entry', 'contact'])) {
        wp_dequeue_script('wpcf7-recaptcha');
        wp_dequeue_script('google-recaptcha');
    }
}, 100);

/* スタッフ: ローマ字苗字フィールド（パンくず用） */
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    acf_add_local_field_group([
        'key'    => 'group_staff_name_romaji',
        'title'  => 'スタッフ: ローマ字苗字',
        'fields' => [
            [
                'key'          => 'field_staff_name_romaji',
                'label'        => 'ローマ字苗字（パンくず用）',
                'name'         => 'name_romaji',
                'type'         => 'text',
                'instructions' => '例: NISHIMURA（大文字推奨）',
            ],
        ],
        'location'   => [[['param' => 'post_type', 'operator' => '==', 'value' => 'staff']]],
        'menu_order' => 10,
    ]);
});

/* ブログ個別記事: SEO タイトル・ディスクリプション メタボックス */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'seo_meta_box',
        'SEO 設定（タイトル・ディスクリプション）',
        function ($post) {
            wp_nonce_field('seo_meta_box_nonce', 'seo_meta_box_nonce');
            $seo_title = get_post_meta($post->ID, '_seo_title', true);
            $seo_desc  = get_post_meta($post->ID, '_seo_description', true);
            ?>
<p style="margin-bottom:4px"><label for="seo_title"><strong>SEOタイトル</strong>（空欄で記事タイトルを自動使用）</label></p>
<input type="text" id="seo_title" name="seo_title" value="<?php echo esc_attr($seo_title); ?>"
    placeholder="例: 新入社員研修を実施 | TETOTE採用ブログ" style="width:100%;margin-bottom:12px">
<p style="margin-bottom:4px"><label for="seo_description"><strong>メタディスクリプション</strong>（空欄で本文冒頭を自動使用・120字前後推奨）</label>
</p>
<textarea id="seo_description" name="seo_description" rows="3"
    placeholder="例: 2023年3月、新入社員向けに入社前研修を実施しました。ビジネスマナーや会社理念について学びました。"
    style="width:100%"><?php echo esc_textarea($seo_desc); ?></textarea>
<?php
        },
        'post',
        'normal',
        'high'
    );
});

add_action('save_post', function ($post_id) {
    if (!isset($_POST['seo_meta_box_nonce']) ||
        !wp_verify_nonce($_POST['seo_meta_box_nonce'], 'seo_meta_box_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    update_post_meta($post_id, '_seo_title',       sanitize_text_field($_POST['seo_title'] ?? ''));
    update_post_meta($post_id, '_seo_description', sanitize_textarea_field($_POST['seo_description'] ?? ''));
});

add_action('wp_head', function () {
    if (!is_single()) return;
    global $post;

    // タイトル（手動入力 → なければ WordPress の自動タイトルに任せる）
    $seo_title = get_post_meta($post->ID, '_seo_title', true);
    if ($seo_title) {
        // wp_title フィルターで上書き（title-tag 対応）
        add_filter('pre_get_document_title', function () use ($seo_title) {
            return $seo_title;
        });
    }

    // ディスクリプション（手動入力 → 抜粋 → 本文冒頭）
    $seo_desc = get_post_meta($post->ID, '_seo_description', true);
    if (!$seo_desc) {
        $seo_desc = has_excerpt()
            ? get_the_excerpt()
            : wp_trim_words(strip_shortcodes(get_the_content()), 70, '');
    }
    $seo_desc = wp_strip_all_tags($seo_desc);
    if ($seo_desc) {
        echo '<meta name="description" content="' . esc_attr($seo_desc) . '">' . "\n";
    }
}, 1);

/* Breadcrumb NavXT — 個別投稿ページのカテゴリークラムを除去 */
add_filter('bcn_breadcrumb_trail', function($trail) {
    if (is_single()) {
        foreach ($trail->breadcrumbs as $crumb) {
            if (in_array('category', $crumb->get_types())) {
                $crumb->set_template('');
            }
        }
    }
    return $trail;
});