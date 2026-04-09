<h2 class="entry-title"><?php echo esc_html(get_theme_mod('radio_station_no_results_page_title',__('Nothing Found','radio-station')));?></h2>

<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
	<p><?php printf( esc_html__( 'Ready to publish your first post? Get started here.', 'radio-station' ), esc_url( admin_url( 'post-new.php' ) ) ); ?></p>
	<?php elseif ( is_search() ) : ?>
	<p><?php echo esc_html(get_theme_mod('radio_station_no_results_page_content',__('Sorry, but nothing matched your search terms. Please try again with some different keywords.','radio-station')));?></p><br />
		<?php get_search_form(); ?>
	<?php else : ?>
	<p><?php esc_html_e( 'Dont worry&hellip it happens to the best of us.', 'radio-station' ); ?></p><br />
	<div class="more-btn">
		<a href="<?php echo esc_url(home_url() ); ?>"><?php esc_html_e( 'Back to Home Page', 'radio-station' ); ?><span class="screen-reader-text"><?php esc_html_e( 'Back to Home Page','radio-station' );?></span></a>
	</div>
<?php endif; ?>