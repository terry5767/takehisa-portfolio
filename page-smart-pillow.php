<?php
/*
Template Name: Smart Pillow LP
*/
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>極上の眠りへ。重力分散型スマート枕</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Noto+Serif+JP:wght@300;400;700&display=swap"
        rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body>
    
    <header>
        <div class="logo">LUXE SLEEP</div>
        <!-- Simple nav for LP if needed, but original HTML only had logo in header -->
    </header>

    <section class="hero">
        <div class="container hero-content">
            <h1>GRAVITY ZERO</h1>
            <p>まるで無重力。AIが導く、かつてない睡眠体験。</p>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/smart-pillow.png" alt="Smart Pillow Product Shot" class="hero-image">
            <a href="#features" class="btn">DISCOVER MORE</a>
        </div>
        <div class="scrolling-text" style="bottom: 20px; opacity: 0.1;">
            INTELLIGENT SLEEP TECHNOLOGY - LUXE SLEEP
        </div>
    </section>

    <section id="media" class="media-awards">
        <div class="container">
            <div class="text-center">
                <h2 class="media-title">MEDIA & AWARDS</h2>
                <p class="media-subtitle">世界中のメディアや品評会で賞賛されています</p>
                <div class="media-logos">
                    <!-- Placeholder for media logos -->
                     <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/media_logos.png" alt="Featured in Vogue, Wired, Forbes, Good Design Award">
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="section features">
        <div class="container">
            <h2 class="section-title">THE INNOVATION</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <span class="feature-icon">◈</span>
                    <h3>AIモニタリング</h3>
                    <p class="desc">睡眠中の寝返り、呼吸、心拍をミリ秒単位で解析。あなたの眠りの質を可視化します。</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">❖</span>
                    <h3>自動高さ調整</h3>
                    <p class="desc">内蔵されたマイクロエアセルが、首の角度に合わせて高さを自動で最適化。</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">✦</span>
                    <h3>温度コントロール</h3>
                    <p class="desc">深部体温のリズムに合わせて、枕の表面温度を0.1度単位で微調整。</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section benefits">
        <div class="container">
            <div class="benefit-item">
                <div class="benefit-text">
                    <h3 class="eng-text">REAL TIME ADJUSTMENT</h3>
                    <p class="gold-text" style="margin-bottom: 20px;">一瞬で、最適な高さへ。</p>
                    <p>横向き寝も、仰向け寝も。あなたが動くたびに、枕が呼吸するように形状を変えます。首への負担を極限まで減らし、朝起きた時の「重だるさ」から解放します。</p>
                </div>
                <div class="benefit-visual">
                    <!-- Visual Placeholder -->
                     <div class="ai-demo-container">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/ai_monitor.png" alt="AI Monitoring Visualization" class="ai-demo-img">
                        <div class="scan-line"></div>
                        <div class="ai-overlay-text">AI ACTIVE: OPTIMIZING...</div>
                     </div>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-text">
                    <h3 class="eng-text">DEEP SLEEP INDUCTION</h3>
                    <p class="gold-text" style="margin-bottom: 20px;">秒速で、深遠なる眠りへ。</p>
                    <p>独自のバイノーラルビート波形を骨伝導で再生。脳波をα波からθ波へと誘導し、布団に入ってから入眠までの時間を劇的に短縮します。</p>
                </div>
                <div class="benefit-visual">
                     <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/story_sketch.png" alt="Deep Sleep Concept Art" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
                </div>
            </div>
        </div>
    </section>

    <section class="section comparison">
        <div class="container">
            <h2 class="section-title">COMPARISON</h2>
            <div class="table-container">
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>一般的な高級枕</th>
                            <th class="luxe-col header-highlight">LUXE SLEEP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="feature-name">高さ調整</td>
                            <td class="competitor-col">手動（中材の出し入れ）</td>
                            <td class="luxe-col">
                                <span class="icon gold">★</span>
                                <span class="desc">AI完全自動調整</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="feature-name">通気性</td>
                            <td class="competitor-col">素材依存</td>
                            <td class="luxe-col">
                                <span class="icon gold">★</span>
                                <span class="desc">アクティブエアフロー</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="feature-name">睡眠データ</td>
                            <td class="competitor-col">なし</td>
                            <td class="luxe-col">
                                <span class="icon gold">★</span>
                                <span class="desc">アプリ連携・詳細分析</span>
                            </td>
                        </tr>
                         <tr>
                            <td class="feature-name">入眠サポート</td>
                            <td class="competitor-col">なし</td>
                            <td class="luxe-col">
                                <span class="icon gold">★</span>
                                <span class="desc">骨伝導サウンド</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="voice section">
        <div class="container">
            <h2 class="section-title">VOICE</h2>
            <div class="voice-grid">
                <div class="voice-card">
                    <div class="stars">★★★★★</div>
                    <h3>「睡眠の概念が変わった」</h3>
                    <p class="review-text">今まで3万円以上の枕をいくつも試してきましたが、どれもイマイチ。でもこれは別格です。朝起きた時の首の軽さが全然違います。</p>
                    <p class="user-info">30代 男性 / IT経営者</p>
                </div>
                <div class="voice-card">
                    <div class="stars">★★★★★</div>
                    <h3>「パートナーにプレゼント」</h3>
                    <p class="review-text">夫のいびきが改善されればと思い購入。AIが姿勢を調整してくれるおかげか、静かに眠ってくれるようになりました。</p>
                    <p class="user-info">40代 女性 / 主婦</p>
                </div>
                <div class="voice-card">
                    <div class="stars">★★★★★</div>
                    <h3>「仕事のパフォーマンスが向上」</h3>
                    <p class="review-text">短時間睡眠でも深く眠れるようになった気がします。日中の集中力が上がり、元が取れたと感じています。</p>
                    <p class="user-info">20代 男性 / クリエイター</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section faq">
        <div class="container">
            <h2 class="section-title">FAQ</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-question">
                        <span class="faq-q-icon">Q</span>
                        洗濯はできますか？
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="faq-a-icon">A</span>
                            <p>外側のカバーは取り外して洗濯機で洗えます。本体は精密機器を含むため、水洗いはできませんが、抗菌・防臭加工が施されています。</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <span class="faq-q-icon">Q</span>
                        動作音や振動で目が覚めることはありませんか？
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="faq-a-icon">A</span>
                            <p>超静音設計のマイクロアクチュエーターを採用しており、調整時の音は20dB以下（木の葉の触れ合う音程度）です。睡眠を妨げることはありませんのでご安心ください。</p>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        <span class="faq-q-icon">Q</span>
                        万が一、体に合わなかった場合の保証はありますか？
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="faq-a-icon">A</span>
                            <p>本製品には「30日間全額返金保証」が付帯しています。実際にお試しいただき、万が一ご満足いただけない場合は、商品到着から30日以内であれば返品・返金を承ります。</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="purchase" class="section cta">
        <div class="container">
            <h2>OWN THE NIGHT</h2>
            <p class="price">¥48,000 (Tax Included)</p>
            <a href="#" class="btn" onclick="alert('Thank you for your interest. Pre-orders start soon.')">ORDER NOW</a>

            <div class="trust-container">
                <div class="trust-item payments">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/payment_logos.png"
                        alt="Accepted Payment Methods: VISA, Mastercard, JCB, AMEX, Apple Pay, Google Pay">
                </div>
                <div class="trust-item security">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/ssl_badge.png" alt="SSL Secure Connection">
                </div>
                <div class="trust-item guarantee">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/smart-pillow/images/guarantee_seal.png" alt="30 Days Money Back Guarantee">
                </div>
            </div>

            <p style="margin-top: 20px; font-size: 0.9rem; color: var(--accent-gold);">Limited Edition: First 100 units
                only</p>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2026 LUXE SLEEP Inc. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Sticky CTA -->
    <div id="sticky-cta" class="sticky-cta">
        <div class="sticky-cta-text">
            <span class="sticky-badge">初回在庫：残りわずか</span>
            <span class="sticky-main-text">¥48,000 (Tax Included)</span>
            <span class="sticky-sub-text">全額返金保証 / カード・あと払い対応</span>
        </div>
        <a href="#purchase" class="sticky-btn">今すぐ限定100台を手に入れる</a>
    </div>

    <!-- Exit Intent Popup -->
    <div id="exit-popup" class="exit-popup-overlay">
        <div class="exit-popup-card">
            <span class="close-popup" id="close-popup">&times;</span>
            <h3 class="popup-title">一生モノの眠りを、<br>まずはお試しください。</h3>
            <p class="popup-sub">30日間全額返金保証があるから、<br>リスクゼロで体験できます。</p>

            <div class="popup-offer-box">
                <span class="coupon-label">今すぐ使える10%OFFクーポン</span>
                <div class="coupon-code">LUXE10</div>
            </div>

            <a href="#purchase" class="popup-btn" id="use-coupon">クーポンを使って購入する</a>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>

</html>
