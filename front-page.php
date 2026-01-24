<?php
/*
Template Name: Portfolio Archive
*/
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAKEHISA PORTFOLIO | Future of Living</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;800;900&family=Noto+Sans+JP:wght@400;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <section class="hero-section">
        <h1 class="hero-title">THIS IS<br>MY PORTFOLIO.</h1>
        <div class="scroll-indicator">
            <span class="text">SCROLL</span>
            <span class="arrow"></span>
        </div>
    </section>

    <main class="works-section">
        
        <!-- 01. Smart Pillow -->
        <article class="work-item">
            <div class="work-content">
                <div class="work-info">
                    <span class="work-number">No.01 / AI TECH</span>
                    <h2 class="work-title">SMART<br>PILLOW</h2>
                    <p class="work-desc">AIが睡眠を最適化する。未体験の深い眠りへ。<br>脳波解析センサー搭載の次世代枕。</p>
                    <a href="<?php echo home_url('/smart-pillow/'); ?>" class="btn-view">VIEW PROJECT</a>
                </div>
                <div class="work-visual">
                    <div class="work-image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/smart-pillow.png" alt="Smart Pillow" class="work-image">
                    </div>
                </div>
            </div>
        </article>

        <!-- 02. Floating Speaker -->
        <article class="work-item">
            <div class="work-content">
                <div class="work-info">
                    <span class="work-number">No.02 / ACOUSTIC</span>
                    <h2 class="work-title">FLOATING<br>SPEAKER</h2>
                    <p class="work-desc">重力から解放された音。真空管の温もりと<br>磁気浮遊のテクノロジーが融合。</p>
                    <a href="<?php echo home_url('/floating-speaker/'); ?>" class="btn-view">VIEW PROJECT</a>
                </div>
                <div class="work-visual">
                    <div class="work-image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/floating-speaker/images/hero_speaker.png" alt="Floating Speaker" class="work-image">
                    </div>
                </div>
            </div>
        </article>

        <!-- 03. Bauhaus Speaker -->
        <article class="work-item">
            <div class="work-content">
                <div class="work-info">
                    <span class="work-number">No.03 / MODERN DESIGN</span>
                    <h2 class="work-title">BAUHAUS<br>AUDIO</h2>
                    <p class="work-desc">機能主義と美学の融合。<br>極限まで無駄を削ぎ落とした工業デザイン。</p>
                    <a href="<?php echo home_url('/bauhaus-smart-speaker/'); ?>" class="btn-view">VIEW PROJECT</a>
                </div>
                <div class="work-visual">
                    <div class="work-image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/bauhaus-smart-speaker/images/speaker.png" alt="Bauhaus Speaker" class="work-image">
                    </div>
                </div>
            </div>
        </article>

        <!-- 04. Smart Aroma -->
        <article class="work-item">
            <div class="work-content">
                <div class="work-info">
                    <span class="work-number">No.04 / RELAXATION</span>
                    <h2 class="work-title">SMART<br>Aroma</h2>
                    <p class="work-desc">香りをデジタル制御する。<br>瞬時に空間のムードを切り替える新しい体験。</p>
                    <a href="<?php echo home_url('/smart-aroma/'); ?>" class="btn-view">VIEW PROJECT</a>
                </div>
                <div class="work-visual">
                    <div class="work-image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-aroma/images/product.png" alt="Smart Aroma" class="work-image">
                    </div>
                </div>
            </div>
        </article>

        <!-- 05. Corporate Site -->
        <article class="work-item">
            <div class="work-content">
                <div class="work-info">
                    <span class="work-number">No.05 / CORPORATE</span>
                    <h2 class="work-title">SAMPLE<br>SEKKOTSUIN</h2>
                    <p class="work-desc">地域に寄り添う、温かみのある信頼のデザイン。<br>実用性とブランディングの両立。</p>
                    <a href="<?php echo home_url('/corporate-yamada-sekkotsuin/'); ?>" class="btn-view">VIEW PROJECT</a>
                </div>
                <div class="work-visual">
                    <div class="work-image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/corporate-yamada-sekkotsuin/images/key-visual-750.png" alt="Sample Sekkotsuin" class="work-image">
                    </div>
                </div>
            </div>
        </article>

    </main>

    <footer class="footer-simple">
        <p>&copy; 2026 TAKEHISA PORTFOLIO. All Rights Reserved.</p>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
