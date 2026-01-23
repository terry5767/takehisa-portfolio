<?php
/*
Template Name: Floating Speaker LP
*/
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Floating Vacuum Tube Speaker | 浮かぶ真空管スピーカー</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Zen+Old+Mincho:wght@400;500;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <header>
        <div class="container hero-content">
            <div class="hero-text">
                <h1>音を、灯す。<br>空間に、浮かぶ。</h1>
                <p>真空管の温かい響きと、魔法のような浮遊体験。<br>
                   サステナブルな素材が織りなす、<br>
                   心安らぐオーガニック・モダンなひとときを。</p>
                <a href="#cta" class="btn-primary">今すぐ体験する</a>
            </div>
            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/floating-speaker/images/hero_speaker.png" alt="Floating Vacuum Tube Speaker in earthy room">
            </div>
        </div>
    </header>

    <section id="features">
        <div class="container">
            <h2 class="section-title">Features</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="icon-box">♪</div>
                    <h3>真空管サウンド</h3>
                    <p>デジタルでは表現できない、倍音豊かな温かみのある音色。アナログの響きが、心に優しく染み渡ります。</p>
                </div>
                <div class="feature-card">
                    <div class="icon-box">⇧</div>
                    <h3>磁気浮遊テクノロジー</h3>
                    <p>最先端の磁気技術により、スピーカーが宙に浮遊。共振を極限まで減らし、クリアで純粋な音を実現しました。</p>
                </div>
                <div class="feature-card">
                    <div class="icon-box">🌿</div>
                    <h3>サステナブル素材</h3>
                    <p>ベース部分には再生木材と天然オイルを使用。環境に配慮し、使い込むほどに味わいが増すデザインです。</p>
                </div>
            </div>
        </div>
    </section>

    <section id="benefits">
        <div class="container">
            <div class="benefit-row">
                <div class="benefit-text">
                    <h3>インテリアに溶け込む<br>アートのような存在感</h3>
                    <p>曲線的なフォルムとアースカラーは、どんなお部屋にも自然に馴染みます。音楽を聴かない時も、そこにあるだけで空間を上質に彩るオブジェとして機能します。</p>
                </div>
                <div class="benefit-visual">Interior Concept</div>
            </div>
            <div class="benefit-row">
                <div class="benefit-text">
                    <h3>一日の終わりに、<br>心ほどけるリラックスを</h3>
                    <p>真空管のほのかな灯りと、浮遊する不思議な視覚体験。好きな音楽を流せば、リビングが極上のリラクゼーション空間へと変わります。</p>
                </div>
                <div class="benefit-visual">Relaxation Time</div>
            </div>
        </div>
    </section>

    <section id="cta">
        <div class="container">
            <div class="cta-box">
                <div class="cta-blob cta-blob-1"></div>
                <div class="cta-blob cta-blob-2"></div>
                <h2>Floating Vacuum Tube Speaker</h2>
                <p>日常に、温もりと魔法を。</p>
                <a href="#" class="btn-primary" style="background-color: #F9F7F2; color: #E07A5F;">購入して詳細を見る</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2026 Floating Sound Lab. All Rights Reserved.</p>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
