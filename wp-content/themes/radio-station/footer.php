<footer>
  <div class="container">
      <?php
        if (is_active_sidebar('radio-station-footer-sidebar')) {
          echo '<div class="row sidebar-area footer-area wow fadeInUp" data-wow-duration="2s">';
            dynamic_sidebar('radio-station-footer-sidebar');
          echo '</div>';
        } else { ?>
          <div id="footer-widgets" role="contentinfo">
            <div class="container">
              <div class="row sidebar-area footer-area">
                <div id="categories-2" class="col-lg-3 col-md-6 widget_categories wow fadeInUp" data-wow-duration="2s">
                    <h4 class="title"><?php esc_html_e('Categories', 'radio-station'); ?></h4>
                    <ul>
                        <?php
                        wp_list_categories(array(
                            'title_li' => '',
                        ));
                        ?>
                    </ul>
                </div>
                <div id="pages-2" class="col-lg-3 col-md-6 widget_pages wow fadeInUp" data-wow-duration="2s">
                    <h4 class="title"><?php esc_html_e('Pages', 'radio-station'); ?></h4>
                    <ul>
                        <?php
                        wp_list_pages(array(
                            'title_li' => '',
                        ));
                        ?>
                    </ul>
                </div>
                <div id="archives-2" class="col-lg-3 col-md-6 widget_archive wow fadeInUp" data-wow-duration="2s">
                    <h4 class="title"><?php esc_html_e('Archives', 'radio-station'); ?></h4>
                    <ul>
                        <?php
                        wp_get_archives(array(
                            'type' => 'postbypost',
                            'format' => 'html',
                            'before' => '<li>',
                            'after' => '</li>',
                        ));
                        ?>
                    </ul>
                </div>
                <div id="calendar" class="col-lg-3 col-md-6 widget_calendar wow fadeInUp" data-wow-duration="2s">
                  <h4 class="title"><?php esc_html_e('Calendar', 'radio-station'); ?></h4>
                  <?php get_calendar(); ?>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>
    </div>
  <div class="copyright">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="copy-text">
            <p class="mb-0 py-3">
            <?php
              if (!get_theme_mod('radio_station_footer_text') ) { ?>
                <a href="<?php echo esc_url(__('https://www.misbahwp.com/products/free-radio-station-wordpress-theme', 'radio-station' )); ?>" target="_blank">
                <?php esc_html_e('Radio WordPress Theme ','radio-station'); ?></a>
              <?php } else {
                echo esc_html(get_theme_mod('radio_station_footer_text'));
              }
            ?>
            <?php if ( get_theme_mod('radio_station_copyright_enable', true) == true ) : ?>
              <?php 
              /* translators: %s: Misbah WP */ 
              printf( esc_html__( 'by %s', 'radio-station' ), 'Misbah WP' ); ?>
              <a href="<?php echo esc_url(__('https://wordpress.org', 'radio-station' )); ?>" rel="generator"><?php  /* translators: %s: WordPress */  printf( esc_html__( ' | Proudly powered by %s', 'radio-station' ), 'WordPress' ); ?></a>
            <?php endif; ?>
                <?php $radio_station_footer_settings = get_theme_mod( 'radio_station_footer_social_links_settings' ); ?>
                <?php if ( is_array($radio_station_footer_settings) || is_object($radio_station_footer_settings) ){ ?>
                        <?php foreach( $radio_station_footer_settings as $radio_station_footer_setting ) { ?>
                        <a class="social-links" href="<?php echo esc_url( $radio_station_footer_setting['link_url'] ); ?>">
                            <i class="<?php echo esc_attr( $radio_station_footer_setting['link_text'] ); ?> me-3"></i>
                        </a>
                    <?php } ?>
                <?php } ?>
          </p>
          </div>
        </div>
      </div>
    </div>
  </div>
    <?php if ( get_theme_mod('radio_station_scroll_enable_setting', true) == true ) : ?>
      <div class="scroll-up">
        <a href="#tobottom"><i class="fa fa-arrow-up"></i></a>
      </div>
    <?php endif; ?>
</footer>

<?php wp_footer(); ?>

</body>
</html>
