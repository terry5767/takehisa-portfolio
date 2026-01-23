<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php if ( is_page( 'corporate-yamada-sekkotsuin' ) ) : ?>
        <link 
            rel="preload" 
            fetchpriority="high"
            as="image" 
            href="<?php echo esc_url( get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-sp-1000.webp') ); ?>" 
            type="image/webp"
            media="(max-width: 958px)" 
        /><!-- メインビジュアルを読み込んでから、移行のコンテンツを読み込む(営業日などが先に表示されてしまうため。)-->
        <link
            rel="preload"
            fetchpriority="high"
            as="image"
            href="<?php echo esc_url( get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-pc-2000.webp') ); ?>"
            type="image/webp"
            media="(min-width: 959px)"
        />
    <?php endif; ?>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="skip-link screen-reader-text"  href="#content">
        コンテンツへスキップ
    </a>

    <header class="header">
        <div class="inner">
            <a href="https://takehisa-portfolio.com/works-corporate/corporate-yamada-sekkotsuin/">
                <h1 class="logo">
                    <img src="<?php echo esc_url( get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/logo-sample.svg') ); ?>" alt="サンプル接骨院">
                </h1>
            </a>

            <div id="hamburger" class="hamburger btn-sp">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <?php
                wp_nav_menu([
                    'theme_location'  => 'header-nav',
                    'container'       => 'nav',
                    'container_id'    => 'global-nav',
                    'container_class' => 'global-nav',
                ]);
            ?>


        </div><!-- /.inner -->
    </header><!-- /.header -->

    <div id="content" class="site-content">
