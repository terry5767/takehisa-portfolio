    </div><!-- /.site-content -->
    <footer class="site-footer">
        <div class="inner">
            <?php if ( is_active_sidebar( 'footer-yamada' ) ) : ?>
                <aside class="widget-area" role="complementary" aria-label="フッター">
                    <div class="widget-column footer-widget-1">
                        <?php dynamic_sidebar( 'footer-yamada' ); ?>
                    </div>
                </aside>
            <?php endif; ?>

    
            <div class="site-info">
                <small>&copy; <?php echo date('Y'); ?> Terry All Rights Reserved.</small>
            </div><!-- /.site-info -->
        </div><!-- /.inner -->

        <?php get_template_part('template-parts/corporate-yamada-sekkotsuin/cta'); ?>
    </footer><!-- /.site-footer -->

</div><!-- /#page -->
<?php wp_footer(); ?>
</body>
</html>
