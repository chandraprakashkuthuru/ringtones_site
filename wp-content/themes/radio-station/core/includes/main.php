<?php

/**
* Get started notice
*/

add_action( 'wp_ajax_radio_station_dismissed_notice_handler', 'radio_station_ajax_notice_handler' );

function radio_station_ajax_notice_handler() {
    if ( isset( $_POST['type'] ) ) {
        $type = sanitize_text_field( wp_unslash( $_POST['type'] ) );
        update_option( 'dismissed-' . $type, TRUE );
    }
}

function radio_station_deprecated_hook_admin_notice() {
    // Check if it's been dismissed...
    if ( ! get_option( 'dismissed-get_started', false ) ) {
        $current_screen = get_current_screen();

        // Check screen ID correctly
        if ( 
            $current_screen && 
            $current_screen->id !== 'appearance_page_radio-station-guide-page' &&
            $current_screen->id !== 'appearance_page_radiostation-wizard'
        ) {
            $radio_station_comments_theme = wp_get_theme();
            ?>
            <div class="radio-station-notice-wrapper updated notice notice-get-started-class is-dismissible" data-notice="get_started">
                <div class="radio-station-notice">
                    <div class="radio-station-notice-content">
                        <div class="radio-station-notice-heading">
                            <h2>
                                <?php esc_html_e('Thanks For Installing ', 'radio-station'); ?>
                                <?php echo esc_html( $radio_station_comments_theme ); ?>
                                <?php esc_html_e('Theme', 'radio-station'); ?>
                            </h2>
                            <p>
                                <?php
                                /* translators: %s: theme name */
                                printf(
                                    esc_html__("%s is now installed and ready to use. We've provided some links to get you started.", 'radio-station'),
                                    $radio_station_comments_theme
                                );
                                ?>
                            </p>
                        </div>
                        <div class="diplay-flex-btn">
                            <a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=radio-station-guide-page' ) ); ?>">
                                <?php echo esc_html__('GET STARTED', 'radio-station'); ?>
                            </a>
                            <a class="button button-primary" target="_blank" href="<?php echo esc_url( RADIO_STATION_BUY_NOW ); ?>">
                                <?php echo esc_html__('GO TO PREMIUM', 'radio-station'); ?>
                            </a>
                            <a class="button button-primary import" href="<?php echo esc_url( admin_url( 'themes.php?page=radiostation-wizard' ) ); ?>">
                                <?php echo esc_html__('ONE CLICK DEMO IMPORTER', 'radio-station'); ?>
                            </a>
                        </div>
                    </div>
                    <div class="radio-station-notice-img">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/notification.png' ); ?>" alt="<?php esc_attr_e('logo', 'radio-station'); ?>">
                    </div>
                </div>
            </div>
            <?php
        }
    }
}
add_action( 'admin_notices', 'radio_station_deprecated_hook_admin_notice' );

add_action( 'admin_menu', 'radio_station_getting_started' );
function radio_station_getting_started() {
	add_theme_page( esc_html__('Get Started', 'radio-station'), esc_html__('Get Started', 'radio-station'), 'edit_theme_options', 'radio-station-guide-page', 'radio_station_test_guide');
}

function radio_station_admin_enqueue_scripts() {
	wp_enqueue_style( 'radio-station-admin-style', esc_url( get_template_directory_uri() ).'/css/main.css' );
	wp_enqueue_script( 'radio-station-admin-script', get_template_directory_uri() . '/js/radio-station-admin-script.js', array( 'jquery' ), '', true );
    wp_localize_script( 'radio-station-admin-script', 'radio_station_ajax_object',
        array( 'ajax_url' => admin_url( 'admin-ajax.php' ) )
    );
}
add_action( 'admin_enqueue_scripts', 'radio_station_admin_enqueue_scripts' );

if ( ! defined( 'RADIO_STATION_DOCS_FREE' ) ) {
define('RADIO_STATION_DOCS_FREE',__('https://demo.misbahwp.com/docs/radio-station-free-docs/','radio-station'));
}
if ( ! defined( 'RADIO_STATION_DOCS_PRO' ) ) {
define('RADIO_STATION_DOCS_PRO',__('https://demo.misbahwp.com/docs/radio-station-pro-docs','radio-station'));
}
if ( ! defined( 'RADIO_STATION_BUY_NOW' ) ) {
define('RADIO_STATION_BUY_NOW',__('https://www.misbahwp.com/products/radio-wordpress-theme','radio-station'));
}
if ( ! defined( 'RADIO_STATION_SUPPORT_FREE' ) ) {
define('RADIO_STATION_SUPPORT_FREE',__('https://wordpress.org/support/theme/radio-station','radio-station'));
}
if ( ! defined( 'RADIO_STATION_REVIEW_FREE' ) ) {
define('RADIO_STATION_REVIEW_FREE',__('https://wordpress.org/support/theme/radio-station/reviews/#new-post','radio-station'));
}
if ( ! defined( 'RADIO_STATION_DEMO_PRO' ) ) {
define('RADIO_STATION_DEMO_PRO',__('https://demo.misbahwp.com/premium-radio-station/','radio-station'));
}
if( ! defined( 'RADIO_STATION_THEME_BUNDLE' ) ) {
define('RADIO_STATION_THEME_BUNDLE',__('https://www.misbahwp.com/products/wordpress-bundle','radio-station'));
}

function radio_station_test_guide() { 
	$theme = wp_get_theme(); ?>
	
	<div class="wrap" id="main-page">
		<div id="lefty">
			<div id="admin_links">
				<a href="<?php echo esc_url( RADIO_STATION_DOCS_FREE ); ?>" target="_blank" class="blue-button-1"><?php esc_html_e( 'Documentation', 'radio-station' ) ?></a>			
				<a href="<?php echo esc_url( admin_url('customize.php') ); ?>" id="customizer" target="_blank"><?php esc_html_e( 'Customize', 'radio-station' ); ?> </a>
				<a class="blue-button-1" href="<?php echo esc_url( RADIO_STATION_SUPPORT_FREE ); ?>" target="_blank" class="btn3"><?php esc_html_e( 'Support', 'radio-station' ) ?></a>
				<a class="blue-button-2" href="<?php echo esc_url( RADIO_STATION_REVIEW_FREE ); ?>" target="_blank" class="btn4"><?php esc_html_e( 'Review', 'radio-station' ) ?></a>
			</div>
			<div id="description">
				<h3><?php esc_html_e('Welcome! Thank you for choosing ','radio-station'); ?><?php echo esc_html( $theme ); ?>  <span><?php esc_html_e('Version: ', 'radio-station'); ?><?php echo esc_html($theme['Version']);?></span></h3>
				<div class="demo-import-box">
					<h4><?php echo esc_html__('Import homepage demo in just one click.','radio-station'); ?></h4>
					<p><?php echo esc_html__('Get started with the wordpress theme installation','radio-station'); ?></p>
					<a class="button button-primary import" href="themes.php?page=radiostation-wizard"><?php echo esc_html__('ONE CLICK DEMO IMPORTER','radio-station'); ?></a>
				</div>
				<img class="img_responsive" style="width: 100%;" src="<?php echo esc_url( $theme->get_screenshot() ); ?>" />
				<div id="description-insidee">
					<?php
						$theme = wp_get_theme();
						echo wp_kses_post( apply_filters( 'misbah_theme_description', esc_html( $theme->get( 'Description' ) ) ) );
					?>
				</div>
			</div>
		</div>

		<div id="righty">
			<div class="postboxx donate">
				<h3 class="hndle"><?php esc_html_e( 'Upgrade to Premium', 'radio-station' ); ?></h3>
				<div class="insidee">
					<p><?php esc_html_e('Discover upgraded pro features with premium version click to upgrade.','radio-station'); ?></p>
					<div id="admin_pro_links">
						<a class="blue-button-2" href="<?php echo esc_url( RADIO_STATION_BUY_NOW ); ?>" target="_blank"><?php esc_html_e( 'Go Pro', 'radio-station' ); ?></a>
						<a class="blue-button-1" href="<?php echo esc_url( RADIO_STATION_DEMO_PRO ); ?>" target="_blank"><?php esc_html_e( 'Live Demo', 'radio-station' ) ?></a>
						<a class="blue-button-2" href="<?php echo esc_url( RADIO_STATION_DOCS_PRO ); ?>" target="_blank"><?php esc_html_e( 'Pro Docs', 'radio-station' ) ?></a>
					</div>
				</div>
				<h3 class="hndle bundle"><?php esc_html_e( 'Get All Themes', 'radio-station' ); ?></h3>
				<div class="insidee theme-bundle">
					<img width="100%" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/bundle-image.png' ); ?>" alt="<?php esc_attr_e('WordPress Bundle', 'radio-station'); ?>">
					<p class="offer"><?php esc_html_e('Get 100+ Perfect WordPress Theme In A Single Package at just $89."','radio-station'); ?></p>
					<p class="coupon"><?php esc_html_e('Get Our Theme Pack of 100+ WordPress Themes At 15% Off','radio-station'); ?><span class="coupon-code"><?php esc_html_e('"Bundleup15"','radio-station'); ?></span></p>
					<div id="admin_pro_linkss">
						<a class="blue-button-1" href="<?php echo esc_url( RADIO_STATION_THEME_BUNDLE ); ?>" target="_blank"><?php esc_html_e( 'Buy All Themes - $89', 'radio-station' ) ?></a>
					</div>
				</div>
				<div class="d-table">
			    <ul class="d-column">
			      <li class="feature"><?php esc_html_e('Features','radio-station'); ?></li>
			      <li class="free"><?php esc_html_e('Pro','radio-station'); ?></li>
			      <li class="plus"><?php esc_html_e('Free','radio-station'); ?></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('24hrs Priority Support','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('LearnPress Campatiblity','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Kirki Framework','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Posttype','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('One Click Demo Import','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Section Reordering','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Enable / Disable Option','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Multiple Sections','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Color Pallete','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Widgets','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-yes"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Page Templates','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Advance Typography','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>
			    <ul class="d-row">
			      <li class="points"><?php esc_html_e('Section Background Image / Color ','radio-station'); ?></li>
			      <li class="right"><span class="dashicons dashicons-yes"></span></li>
			      <li class="wrong"><span class="dashicons dashicons-no"></span></li>
			    </ul>		    
	  		</div>
			</div>
		</div>
	</div>

<?php } ?>