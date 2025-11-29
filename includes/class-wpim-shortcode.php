<?php
if (!defined('ABSPATH')) exit;

class WPIM_Shortcode {

    public function __construct() {
        add_shortcode('wp_interactive_map', [ $this, 'render_map' ]);
    }

    public function render_map() {

        ob_start();
        include WPIM_PATH . 'templates/map-template.php';
        return ob_get_clean();
    }
}

new WPIM_Shortcode();
