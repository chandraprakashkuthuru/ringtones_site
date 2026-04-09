<?php
/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class radio_station_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	*/
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_template_directory() ) . '/core/includes/upgrade-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'radio_station_Customize_Section_Pro' );

		// Add the PRO Upgrade section.
		$manager->add_section(
		    new radio_station_Customize_Section_Pro(
		        $manager,
		        'radio_station_upgrade_pro',
		        array(
		            'title'         => esc_html__( 'Radio Station PRO', 'radio-station' ),
		            'pro_text'      => esc_html__( 'Radio Station PRO', 'radio-station' ),
		            'pro_url'       => esc_url( RADIO_STATION_BUY_NOW ),
		            'demo_text'     => esc_html__( 'Demo', 'radio-station' ),
		            'demo_url'      => esc_url( RADIO_STATION_DEMO_PRO ),
		            'support_text'  => esc_html__( 'Support', 'radio-station' ),
		            'support_url'   => esc_url( RADIO_STATION_SUPPORT_FREE ),
		            'bundle_text'   => esc_html__( 'Get All Themes', 'radio-station' ),
		            'bundle_url'    => esc_url( RADIO_STATION_THEME_BUNDLE ),
		            'lite_doc_text' => esc_html__( 'Lite Doc', 'radio-station' ),
		            'lite_doc_url'  => esc_url( RADIO_STATION_DOCS_FREE ),
		            'review_text'   => esc_html__( 'Review', 'radio-station' ),
		            'review_url'    => esc_url( RADIO_STATION_REVIEW_FREE ),
		            'priority'      => 1,
		        )
		    )
		);

	}

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script(
			'radio-station-customize-controls',
			trailingslashit( get_template_directory_uri() ) . '/js/customize-controls.js',
			array( 'customize-controls' )
		);

		wp_enqueue_style(
			'radio-station-customize-controls',
			trailingslashit( get_template_directory_uri() ) . '/css/customize-controls.css'
		);
	}
}

// Doing this customizer thang!
radio_station_Customize::get_instance();
