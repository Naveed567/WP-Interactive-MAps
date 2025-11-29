<?php
/**
 * Plugin Name: WP Interactive Maps
 * Plugin URI: https://github.com/Naveed567/WP-Interactive-Maps
 * Description: A fully customizable interactive map system with dynamic colors, logo, shortcode, and templating. Powered by LeafletJS.
 * Version: 1.0.0
 * Author: Naveed Khan
 * Author URI: https://naveedk.dev
 * Text Domain: wp-interactive-maps
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class WP_Interactive_Maps {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {

        // Constants
        define( 'WPIM_PATH', plugin_dir_path( __FILE__ ) );
        define( 'WPIM_URL', plugin_dir_url( __FILE__ ) );
        define( 'WPIM_VERSION', '1.0.0' );

        // Load dependencies
        require_once WPIM_PATH . 'includes/class-wpim-settings.php';
        require_once WPIM_PATH . 'includes/class-wpim-shortcode.php';
        require_once WPIM_PATH . 'public/class-wpim-public.php';
        require_once WPIM_PATH . 'admin/class-wpim-admin.php';

        // Hooks
        add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'wp-interactive-maps', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }
}

function WPIM() {
    return WP_Interactive_Maps::instance();
}

WPIM();
