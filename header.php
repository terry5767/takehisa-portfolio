<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="skip-link screen-reader-text"  href="#content">
        コンテンツへスキップ
    </a>

    <header class="header">
        <h1 class="logo">
            <img src="<?php echo esc_url( get_theme_file_uri( '/images/logo.svg' ) ); ?>" alt="ロゴ">    
        </h1>
        <p class="btn_pc">
            <a href="#">
                <img src="images/" alt="ナビゲーションメニュー">
            </a>
        </p>
        <p class="btn_sp">
            <a href="#">
                <img src="images/" alt="メニューアイコン">
            </a>
        </p>

    </heder><!-- /.header -->

    <div id="content" class="site-content">
