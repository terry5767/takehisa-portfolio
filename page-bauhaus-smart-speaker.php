<?php
/*
Template Name: Bauhaus Smart Speaker LP
*/
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Levitating Vacuum Tube Speaker - Form Follows Function</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div class="line-x" style="top: 100px;"></div>

    <div class="container">
        <header>
            <div class="logo">BAUHAUS<span>AUDIO</span></div>
            <nav style="font-weight: 700;">No. 2026.01</nav>
        </header>

        <section class="hero">
            <div class="hero-text">
                <h1>重力からの<br>解放。<br>音の解像度。</h1>
                <p
                    style="font-size: 1.2rem; max-width: 400px; margin-top: 2rem; border-left: 4px solid var(--accent-blue); padding-left: 20px;">
                    機能主義と美学の融合。<br>
                    空間を彩る、浮遊する真空管オーディオ。
                </p>
                <div style="margin-top: 40px; width: 50px; height: 5px; background: var(--accent-red);"></div>
            </div>
            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/bauhaus-smart-speaker/images/speaker.png" alt="Levitating Vacuum Tube Speaker">
                <div class="hero-shape"></div>
            </div>
        </section>

        <section class="features">
            <div class="feature-card">
                <div class="feature-number">01</div>
                <h3 class="feature-title">真空管</h3>
                <p>アナログの温もりとデジタル技術の精緻さが交差する。視覚的にも美しい発光。</p>
            </div>
            <div class="feature-card" style="border-top: 10px solid var(--accent-yellow);">
                <div class="feature-number">02</div>
                <h3 class="feature-title">磁気浮上</h3>
                <p>物理的な接触を極限まで排除。振動によるノイズをゼロに近づける浮遊構造。</p>
            </div>
            <div class="feature-card">
                <div class="feature-number">03</div>
                <h3 class="feature-title">全方位音響</h3>
                <p>360度、均一に広がるサウンドスケープ。部屋のどこにいても同じ感動を。</p>
            </div>
        </section>

        <section class="benefits">
            <h2 class="benefits-title">LESS IS<br><span>MORE</span></h2>
            <ul class="benefits-list">
                <li>インテリアとしての圧倒的な存在感</li>
                <li>純粋で歪みのない、本来の音質</li>
                <li>ミニマルな操作性による直感的な体験</li>
                <li>所有する喜びを満たす工業デザイン</li>
            </ul>
        </section>

        <section class="cta">
            <a href="#" class="cta-btn">購入する</a>
            <p style="margin-top: 20px; font-weight: 700; letter-spacing: 2px;">¥128,000 (TAX IN)</p>
        </section>
    </div>
    
    <?php wp_footer(); ?>
</body>

</html>
