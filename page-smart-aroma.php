<?php
/*
Template Name: Smart Aroma LP
*/
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Aroma Diffuser | 次世代の集中力</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Noto+Sans+JP:wght@300;400;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div class="container">
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-text">
                <h1 class="hero-title">FOCUS &<br>RELAXATION</h1>
                <p class="hero-subtitle">集中力を高める次世代の<br>スマートアロマディフューザー</p>
                <div class="glass-card" style="display: inline-block; padding: 20px; backdrop-filter: blur(20px);">
                    <p style="margin: 0 0 15px 0;">香り×テクノロジーで、あなたのパフォーマンスを最大化。</p>
                    <a href="#" class="btn-main">今すぐ購入する</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-aroma/images/product.png" alt="Smart Aroma Diffuser">
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-grid">
            <div class="glass-card feature-item">
                <div class="feature-icon">📱</div>
                <h3 class="feature-title">Smart Control</h3>
                <p>専用アプリで香りの強さやタイマーを自由自在にコントロール。AIがあなたの生活リズムを学習します。</p>
            </div>
            <div class="glass-card feature-item">
                <div class="feature-icon">🧠</div>
                <h3 class="feature-title">Focus Blend</h3>
                <p>集中力を高めるための独自のブレンドオイルに対応。仕事や勉強の効率を劇的に向上させます。</p>
            </div>
            <div class="glass-card feature-item">
                <div class="feature-icon">🤫</div>
                <h3 class="feature-title">Silent Tech</h3>
                <p>図書館よりも静かな15dB以下の超静音設計。睡眠時や集中したい時にノイズになりません。</p>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="benefits">
            <div class="glass-card">
                <h2 class="section-title">Why Choose Us?</h2>
                <div class="benefit-content">
                    <div class="benefit-row">
                        <div class="benefit-number">01</div>
                        <div class="benefit-text">
                            <h3>驚異的な没入感</h3>
                            <p>香りが脳に直接作用し、スイッチを入れるように集中モードへ。フロー状態への入り口を作ります。</p>
                        </div>
                    </div>
                    <div class="benefit-row">
                        <div class="benefit-number">02</div>
                        <div class="benefit-text">
                            <h3>上質なリラクゼーション</h3>
                            <p>オンとオフの切り替えを香りでサポート。仕事終わりには瞬時にリラックスモードへ。</p>
                        </div>
                    </div>
                    <div class="benefit-row">
                        <div class="benefit-number">03</div>
                        <div class="benefit-text">
                            <h3>インテリアとしての美しさ</h3>
                            <p>どんな空間にも馴染む、洗練された近未来的なデザイン。置くだけで部屋のグレードが上がります。</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section style="text-align: center; margin-bottom: 80px;">
            <div class="glass-card" style="display: inline-block;">
                <h2 style="margin-bottom: 30px; font-size: 2rem;">未来の香りを体験しよう</h2>
                <a href="#" class="btn-main">特別価格で購入する</a>
            </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2026 Smart Aroma Diffuser. All rights reserved.</p>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
