<?php
/**
 * Plugin Name: RB Offcanvas
 * Description: Adds a GSAP-powered fullscreen Offcanvas animation as an Elementor widget.
 * Version: 1.1.0
 * Author: Rony
 * Author URI: https://ronybormon.com
 * Text Domain: rb-offcanvas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RB_PLUGIN_FILE', __FILE__ );
define( 'RB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'RB_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'RB_VERSION', '1.1.0' );

final class RB_Plugin {
	public function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'missing_elementor_notice' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	public function missing_elementor_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'RB Offcanvas requires Elementor to be installed and activated.', 'rb-offcanvas' )
		);
	}

	public function register_assets() {
		wp_register_style(
			'rb-widget',
			RB_PLUGIN_URL . 'assets/css/menu-reveal-widget.css',
			array(),
			RB_VERSION
		);

		wp_register_script(
			'gsap',
			'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
			array(),
			'3.12.5',
			true
		);

		wp_register_script(
			'rb-widget',
			RB_PLUGIN_URL . 'assets/js/menu-reveal-widget.js',
			array( 'jquery', 'gsap' ),
			RB_VERSION,
			true
		);
	}

	public function register_widgets( $widgets_manager ) {
		require_once RB_PLUGIN_PATH . 'includes/class-menu-reveal-widget.php';
		$widgets_manager->register( new \RB_Offcanvas_Widget() );
	}
}

new RB_Plugin();

