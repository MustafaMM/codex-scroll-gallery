<?php
/**
 * Plugin Name: Codex Scroll Gallery for Elementor
 * Description: A reusable, scroll-scrubbed image gallery that expands its featured image to a full-screen story panel.
 * Version: 1.0.12
 * Author: Codex
 * Text Domain: codex-scroll-gallery
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CSG_VERSION', '1.0.12' );
define( 'CSG_FILE', __FILE__ );
define( 'CSG_PATH', plugin_dir_path( __FILE__ ) );
define( 'CSG_URL', plugin_dir_url( __FILE__ ) );

final class Codex_Scroll_Gallery_Plugin {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ), 20 );
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/before_register_scripts', array( $this, 'register_assets' ) );
		add_action( 'elementor/frontend/before_register_styles', array( $this, 'register_assets' ) );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 5 );
	}

	public function register_assets() {
		if ( ! wp_script_is( 'csg-gsap', 'registered' ) ) {
			wp_register_script(
				'csg-gsap',
				CSG_URL . 'assets/vendor/gsap.min.js',
				array(),
				'3.13.0',
				true
			);

			wp_register_script(
				'csg-scrolltrigger',
				CSG_URL . 'assets/vendor/ScrollTrigger.min.js',
				array( 'csg-gsap' ),
				'3.13.0',
				true
			);

			wp_register_script(
				'csg-flip',
				CSG_URL . 'assets/vendor/Flip.min.js',
				array( 'csg-gsap' ),
				'3.13.0',
				true
			);

			wp_register_script(
				'csg-widget',
				CSG_URL . 'assets/js/widget.js',
				array( 'jquery', 'elementor-frontend', 'csg-gsap', 'csg-scrolltrigger', 'csg-flip' ),
				CSG_VERSION,
				true
			);
		}

		if ( ! wp_style_is( 'csg-widget', 'registered' ) ) {
			wp_register_style(
				'csg-widget',
				CSG_URL . 'assets/css/widget.css',
				array(),
				CSG_VERSION
			);
		}
	}

	public function register_widgets( $widgets_manager ) {
		require_once CSG_PATH . 'includes/class-csg-widget.php';
		$widgets_manager->register( new \Codex_Scroll_Gallery_Widget() );
	}

	public function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'Codex Scroll Gallery requires Elementor to be installed and active.', 'codex-scroll-gallery' );
		echo '</p></div>';
	}
}

Codex_Scroll_Gallery_Plugin::instance();
