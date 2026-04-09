<?php

class Radio_Station_Customizer_Notify {

	private $config = array(); // Declare $config property
	
	private $radio_station_recommended_actions;
	
	private $recommended_plugins;
	
	private static $instance;
	
	private $radio_station_recommended_actions_title;
	
	private $radio_station_recommended_plugins_title;
	
	private $dismiss_button;
	
	private $radio_station_install_button_label;
	
	private $radio_station_activate_button_label;
	
	private $radio_station_deactivate_button_label;

	
	public static function init( $config ) {
		if ( ! isset( self::$instance ) && ! ( self::$instance instanceof Radio_Station_Customizer_Notify ) ) {
			self::$instance = new Radio_Station_Customizer_Notify;
			if ( ! empty( $config ) && is_array( $config ) ) {
				self::$instance->config = $config;
				self::$instance->setup_config();
				self::$instance->setup_actions();
			}
		}

	}

	
	public function setup_config() {

		global $radio_station_customizer_notify_recommended_plugins;
		global $radio_station_customizer_notify_radio_station_recommended_actions;

		global $radio_station_install_button_label;
		global $radio_station_activate_button_label;
		global $radio_station_deactivate_button_label;

		$this->radio_station_recommended_actions = isset( $this->config['radio_station_recommended_actions'] ) ? $this->config['radio_station_recommended_actions'] : array();
		$this->recommended_plugins = isset( $this->config['recommended_plugins'] ) ? $this->config['recommended_plugins'] : array();

		$this->radio_station_recommended_actions_title = isset( $this->config['radio_station_recommended_actions_title'] ) ? $this->config['radio_station_recommended_actions_title'] : '';
		$this->radio_station_recommended_plugins_title = isset( $this->config['radio_station_recommended_plugins_title'] ) ? $this->config['radio_station_recommended_plugins_title'] : '';
		$this->dismiss_button            = isset( $this->config['dismiss_button'] ) ? $this->config['dismiss_button'] : '';

		$radio_station_customizer_notify_recommended_plugins = array();
		$radio_station_customizer_notify_radio_station_recommended_actions = array();

		if ( isset( $this->recommended_plugins ) ) {
			$radio_station_customizer_notify_recommended_plugins = $this->recommended_plugins;
		}

		if ( isset( $this->radio_station_recommended_actions ) ) {
			$radio_station_customizer_notify_radio_station_recommended_actions = $this->radio_station_recommended_actions;
		}

		$radio_station_install_button_label    = isset( $this->config['radio_station_install_button_label'] ) ? $this->config['radio_station_install_button_label'] : '';
		$radio_station_activate_button_label   = isset( $this->config['radio_station_activate_button_label'] ) ? $this->config['radio_station_activate_button_label'] : '';
		$radio_station_deactivate_button_label = isset( $this->config['radio_station_deactivate_button_label'] ) ? $this->config['radio_station_deactivate_button_label'] : '';

	}

	
	public function setup_actions() {

		// Register the section
		add_action( 'customize_register', array( $this, 'radio_station_plugin_notification_customize_register' ) );

		// Enqueue scripts and styles
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'radio_station_customizer_notify_scripts_for_customizer' ), 0 );

		/* ajax callback for dismissable recommended actions */
		add_action( 'wp_ajax_quality_customizer_notify_dismiss_action', array( $this, 'radio_station_customizer_notify_dismiss_recommended_action_callback' ) );

		add_action( 'wp_ajax_ti_customizer_notify_dismiss_recommended_plugins', array( $this, 'radio_station_customizer_notify_dismiss_recommended_plugins_callback' ) );

	}

	
	public function radio_station_customizer_notify_scripts_for_customizer() {

		wp_enqueue_style( 'radio-station-customizer-notify-css', get_template_directory_uri() . '/core/includes/customizer-notice/css/radio-station-customizer-notify.css', array());

		wp_enqueue_style( 'plugin-install' );
		wp_enqueue_script( 'plugin-install' );
		wp_add_inline_script( 'plugin-install', 'var pagenow = "customizer";' );

		wp_enqueue_script( 'updates' );

		wp_enqueue_script( 'radio-station-customizer-notify-js', get_template_directory_uri() . '/core/includes/customizer-notice/js/radio-station-customizer-notify.js', array( 'customize-controls' ));
		wp_localize_script(
			'radio-station-customizer-notify-js', 'radiostationCustomizercompanionObject', array(
				'ajaxurl'            => admin_url( 'admin-ajax.php' ),
				'template_directory' => get_template_directory_uri(),
				'base_path'          => admin_url(),
				'activating_string'  => __( 'Activating', 'radio-station' ),
			)
		);

	}

	
	public function radio_station_plugin_notification_customize_register( $wp_customize ) {

		
		require_once get_template_directory() . '/core/includes/customizer-notice/radio-station-customizer-notify-section.php';

		$wp_customize->register_section_type( 'Radio_Station_Customizer_Notify_Section' );

		$wp_customize->add_section(
			new Radio_Station_Customizer_Notify_Section(
				$wp_customize,
				'radio-station-customizer-notify-section',
				array(
					'title'          => $this->radio_station_recommended_actions_title,
					'plugin_text'    => $this->radio_station_recommended_plugins_title,
					'dismiss_button' => $this->dismiss_button,
					'priority'       => 0,
				)
			)
		);

	}

	
	public function radio_station_customizer_notify_dismiss_recommended_action_callback() {

		global $radio_station_customizer_notify_radio_station_recommended_actions;

		$action_id = ( isset( $_GET['id'] ) ) ? $_GET['id'] : 0;

		echo esc_html( $action_id ); /* this is needed and it's the id of the dismissable required action */ 

		if ( ! empty( $action_id ) ) {
			
			if ( get_option( 'radio_station_customizer_notify_show' ) ) {

				$radio_station_customizer_notify_show_radio_station_recommended_actions = get_option( 'radio_station_customizer_notify_show' );
				switch ( $_GET['todo'] ) {
					case 'add':
						$radio_station_customizer_notify_show_radio_station_recommended_actions[ $action_id ] = true;
						break;
					case 'dismiss':
						$radio_station_customizer_notify_show_radio_station_recommended_actions[ $action_id ] = false;
						break;
				}
				update_option( 'radio_station_customizer_notify_show', $radio_station_customizer_notify_show_radio_station_recommended_actions );

				
			} else {
				$radio_station_customizer_notify_show_radio_station_recommended_actions = array();
				if ( ! empty( $radio_station_customizer_notify_radio_station_recommended_actions ) ) {
					foreach ( $radio_station_customizer_notify_radio_station_recommended_actions as $radio_station_lite_customizer_notify_recommended_action ) {
						if ( $radio_station_lite_customizer_notify_recommended_action['id'] == $action_id ) {
							$radio_station_customizer_notify_show_radio_station_recommended_actions[ $radio_station_lite_customizer_notify_recommended_action['id'] ] = false;
						} else {
							$radio_station_customizer_notify_show_radio_station_recommended_actions[ $radio_station_lite_customizer_notify_recommended_action['id'] ] = true;
						}
					}
					update_option( 'radio_station_customizer_notify_show', $radio_station_customizer_notify_show_radio_station_recommended_actions );
				}
			}
		}
		die(); 
	}

	
	public function radio_station_customizer_notify_dismiss_recommended_plugins_callback() {

		$action_id = ( isset( $_GET['id'] ) ) ? $_GET['id'] : 0;

		echo esc_html( $action_id ); /* this is needed and it's the id of the dismissable required action */

		if ( ! empty( $action_id ) ) {

			$radio_station_lite_customizer_notify_show_recommended_plugins = get_option( 'radio_station_customizer_notify_show_recommended_plugins' );

			switch ( $_GET['todo'] ) {
				case 'add':
					$radio_station_lite_customizer_notify_show_recommended_plugins[ $action_id ] = false;
					break;
				case 'dismiss':
					$radio_station_lite_customizer_notify_show_recommended_plugins[ $action_id ] = true;
					break;
			}
			update_option( 'radio_station_customizer_notify_show_recommended_plugins', $radio_station_lite_customizer_notify_show_recommended_plugins );
		}
		die(); 
	}

}
