<?php if (is_active_sidebar('access-map-yamada')): ?>
    <section id="access" class="access-map">
        <div class="inner">
            <div class="access-map-title">
                <p class="sub">ACCESS</p>
                <h2 class="main">アクセスマップ</h2>
            </div><!-- /.access-map-title -->

            <div class="access-map-content">
                <div class="img-content">
                    <?php dynamic_sidebar('access-map-yamada'); ?>
                </div>

                <div class="text-content">
                    <h3 class="heading ttl-style02">
                        <strong>電車でお越しのお客様</strong>
                    </h3>
                    <p class="description">武蔵野線 武蔵浦和駅から徒歩15分</p>

                    <h3 class="heading ttl-style02">
                        <strong>浦和・大宮方面よりお車でお越しの方</strong>
                    </h3>
                    <p class="description">埼玉県道124号 さいたま市立西浦和小学校付近</p>

                    <h3 class="heading ttl-style02">
                        <strong>戸田・板橋方面よりお車でお越しの方</strong>
                    </h3>
                    <p class="description">埼玉県道124号 ○○信号を右折して直進５分</p>
                </div><!-- /.text-content -->
            </div><!-- /.access-map-content -->


        </div><!-- /.inner -->
    </section><!-- /.access-map -->
<?php endif; ?>
