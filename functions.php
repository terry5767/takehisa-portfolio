<?php
function portfolio_setup() {
    register_nav_menus(
        [
            // サンプル接骨院のヘッダーメニュー用ナビゲーションメニュー
            'header-nav' => 'ヘッダーナビゲーション',
        ]
    ); 
}
add_action('after_setup_theme', 'portfolio_setup');


// サンプル接骨院用widgetエリア
function corporate_yamada_sekkotsuin_widgets_init() {
    register_sidebar( [
        'name'          => 'コーポレートサイトサンプル接骨院のフッター',
        'id'            => 'footer-yamada',
        'description'   => 'コーポレートサイトサンプル接骨院のフッターに表示するウィジェットを追加します。',
        'before_widget' => '<sectiom id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ]);

    register_sidebar( [
        'name'          => 'サンプル接骨院のアクセスマップ',
        'id'            => 'access-map-yamada',
        'description'   => 'アクセスマップコンテンツ用のウィジェットエリア。mapの埋め込みに使用します。',
        'before_widget' => '<section id="%1$s" class="widget %2$s access-map-widget">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title access-map-title">',
        'after_title'   => '</h2>',
    ]);
}
add_action( 'widgets_init', 'corporate_yamada_sekkotsuin_widgets_init' );


function enqueue_scripts() {
    // 共通スタイル
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/style.css'
    );

    // サンプル接骨院専用ページスタイル
    if ( is_page('corporate-yamada-sekkotsuin') ) {
        wp_enqueue_style(
            'corporate-yamada-style',
            get_template_directory_uri() . '/assets/corporate-yamada-sekkotsuin/css/style.css',
        );
    }

    // スマート枕LP専用スタイル
    if ( is_page_template('page-smart-pillow.php') || is_page('smart-pillow') ) {
        wp_enqueue_style(
            'smart-pillow-style',
            get_template_directory_uri() . '/assets/smart-pillow/css/style.css',
        );
        wp_enqueue_script(
            'smart-pillow-script',
            get_template_directory_uri() . '/assets/smart-pillow/js/script.js',
            array(), 
            '1.0.0',
            true
        );
    }

    // 浮遊スピーカーLP専用スタイル
    if ( is_page_template('page-floating-speaker.php') || is_page('floating-speaker') ) {
        wp_enqueue_style(
            'floating-speaker-style',
            get_template_directory_uri() . '/assets/floating-speaker/css/style.css',
        );
    }

    // スマートアロマLP専用スタイル
    if ( is_page_template('page-smart-aroma.php') || is_page('smart-aroma') ) {
        wp_enqueue_style(
            'smart-aroma-style',
            get_template_directory_uri() . '/assets/smart-aroma/css/style.css',
        );
    }

    // バウハウススピーカーLP専用スタイル
    if ( is_page_template('page-bauhaus-smart-speaker.php') || is_page('bauhaus-smart-speaker') ) {
        wp_enqueue_style(
            'bauhaus-smart-speaker-style',
            get_template_directory_uri() . '/assets/bauhaus-smart-speaker/css/style.css',
        );
    }

    // フロントページ（アーカイブ）専用スタイル・スクリプト
    if ( is_front_page() || is_home() ) {
        wp_enqueue_style(
            'front-page-style',
            get_template_directory_uri() . '/assets/front-page/css/style.css',
        );
        wp_enqueue_script(
            'front-page-script',
            get_template_directory_uri() . '/assets/front-page/js/script.js',
            array(), 
            '1.0.0',
            true
        );
    }

    // 親ページと子ページをまとめて条件分岐する場合
    // global $post;
    // $ancestor_id = $post->post_parent;

    // if ($ancestor_id == 123 /* corporate-yamada-sekkotsuin のページID */ || is_page('corporate-yamada-sekkotsuin')) {
           // wp_enqueue_style('corporate-yamada-style', get_template_directory_uri() . '/assets/corporate-yamada-sekkotsuin/css/style.css');
    // }

    wp_enqueue_script(
        'menu-toggle',
        get_template_directory_uri() . '/assets/corporate-yamada-sekkotsuin/js/humberger-toggle.js',
        array(),
        '1.0.0',
        true // フッターで読み込む
    );
}
add_action( 'wp_enqueue_scripts', 'enqueue_scripts' );
