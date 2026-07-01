<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Newsup
 */
?>
    <div class="container-fluid missed-section mg-posts-sec-inner">
        <?php do_action('newsup_action_footer_missed'); ?>
    </div>
    <!--==================== FOOTER AREA ====================-->
    <?php $newsup_footer_widget_background = get_theme_mod('newsup_footer_widget_background');
    $newsup_footer_overlay_color = get_theme_mod('newsup_footer_overlay_color'); 
    $style = !empty($newsup_footer_widget_background) ? "style=background-image:url('".esc_url($newsup_footer_widget_background)."');" : "";
    $fBgColor = !empty($newsup_footer_overlay_color) ? 'style=background-color:'.esc_attr($newsup_footer_overlay_color).'' : ''; ?>
    <footer class="footer back-img" <?php echo $style; ?>>
        <div class="overlay" <?php echo ($fBgColor);?>>
        <?php do_action('newsup_action_footer_widget_area'); 
        do_action('newsup_action_footer_bottom_area'); ?>
            <div class="mg-footer-copyright">
                <!-- ===== نص حقوق النشر المخصص ===== -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <p>
                                &copy; <?php echo date('Y'); ?> 
                                <a href="<?php echo esc_url(home_url('/')); ?>" style="color: #FFC107; font-weight: 600;">
                                    <?php bloginfo('name'); ?>
                                </a>
                                <span style="color: #888; margin: 0 8px;">|</span>
                                <?php _e('جميع الحقوق محفوظة', '213-news'); ?>
                            </p>
                            <p style="font-size: 13px; color: #999; margin-top: 5px;">
                                <?php _e('موقع إخباري جزائري مستقل', '213-news'); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!-- ===== نهاية حقوق النشر ===== -->
            </div>
        <!--/overlay-->
        </div>
    </footer>
    <!--/footer-->
  </div>
    <!--/wrapper-->
    <!--Scroll To Top-->
        <a href="#" class="ta_upscr bounceInup animated"><i class="fas fa-angle-up"></i></a>
    <!-- /Scroll To Top -->
<?php wp_footer(); ?>
</body>
</html>