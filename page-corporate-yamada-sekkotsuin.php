<?php get_template_part('template-parts/corporate-yamada-sekkotsuin/header', 'yamada'); ?>

<section id="home" class="key-visual">
    <picture>
        <source
            type="image/webp"
            media="(min-width: 959px)"
            srcset="
                <?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-pc-3000.webp')); ?> 3000w,
                <?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-pc-2000.webp')); ?> 2000w,
                <?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-pc-1200.webp')); ?> 1200w
            "
            sizes="100vw"
        />

        <source
            type="image/webp"
            media="(max-width: 958px)"
            srcset="
                <?php echo esc_url( get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-sp-1000.webp')); ?> 1000w,
                <?php echo esc_url( get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-sp-750.webp')); ?> 750w,
                <?php echo esc_url( get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-sp-500.webp')); ?> 500w
            "
            sizes="100vw"
        />

        <img 
            src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/key-visual-750.png')); ?>"
            width="750"
            height="844"
            loading="eager"
            fetchpriority="high"
            alt="サンプル接骨院のキービジュアル"
        />
    </picture>
</section><!-- /.key-visual -->


<section id="business-hours" class="sec01">
    <div class="inner">
        <?php get_template_part('template-parts/corporate-yamada-sekkotsuin/business', 'hours'); ?>
    </div><!-- /.inner -->
</section><!-- ./sec01 -->


<section id="services" class="sec02">
    <!--<div class="speech-bubble-sp sp-only">
        <img 
            src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/speech-bubble.svg')); ?>"
            alt="サンプル接骨院の施術-吹き出し見出し"
        />
    </div>-->

    <div class="speech-bubble-recommend">
        <figure>
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/recomend-icon.webp')); ?>"
                alt="サンプル接骨院の施術"
            />
        </figure>
    </div><!-- /.speech-bubble-recommend -->

    <div class="speech-bubble">
        <div class="speech-bubble-top">
            <div class="speech-bubble-title">
                <figure>
                    <img
                        src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/treatment-text-sample.svg')); ?>"
                        alt="サンプル接骨院の施術"
                    />
                </figure>
            </div>
        </div><!-- /.speech-bubble-top -->

        <div class="speech-bubble-bottom">
            <figure>
                <img
                    src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/msg-bubble-under.webp')); ?>"
                    alt="サンプル接骨院の施術"
                />
            </figure>
        </div><!-- /.speech-bubble-bottom -->

    </div><!-- /.speech-bubble -->



    <div class="inner">
        <ul class="banner-list">
            <li>
                <img 
                    src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/banner-01.webp')); ?>"
                    width="750"
                    height="453"
                    alt="Wアプローチ-バナー1"
                />
            </li>
            <li>
                <img 
                    src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/banner-02.webp')); ?>"
                    width="750"
                    height="448"
                    alt="ママさん限定-バナー2"
                />
            </li>
            <li>
                <img 
                    src="<?php echo esc_url(get_theme_file_uri('/assets/corporate-yamada-sekkotsuin/images/banner-03-marumaru.png')); ?>"
                    width="750"
                    height="448"
                    alt="初めての方限定-バナー3"
                />
            </li>
        </ul><!-- /.banner-list -->
    </div><!-- /.inner -->
</section><!-- /.sec02 -->

<?php get_template_part('template-parts/corporate-yamada-sekkotsuin/access-map', 'yamada'); ?>

<?php get_template_part('template-parts/corporate-yamada-sekkotsuin/contact', 'yamada'); ?>

<?php get_template_part('template-parts/corporate-yamada-sekkotsuin/footer', 'yamada'); ?>
