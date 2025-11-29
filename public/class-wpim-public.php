<?php
if (!defined('ABSPATH')) exit;

class WPIM_Public {

    public function __construct() {
        add_action('wp_enqueue_scripts', [ $this, 'assets' ]);
        add_action('wp_head', [ $this, 'dynamic_colors' ]);
    }

    public function assets() {

        // Leaflet
        wp_enqueue_style('leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css');
        wp_enqueue_script('leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', [], null, true);

        // Plugin assets
        wp_enqueue_style('wpim-public', WPIM_URL . 'public/styles.css', [], WPIM_VERSION);
        wp_enqueue_script('wpim-public', WPIM_URL . 'public/scripts.js', ['jquery'], WPIM_VERSION, true);
    }

    public function dynamic_colors() {
        $s = get_option('wpim_settings');
        echo "<style>
        :root {
            --wpim-primary: {$s['primary_color']};
            --wpim-secondary: {$s['secondary_color']};
            --wpim-highlight: {$s['highlight_color']};
        }
        </style>";
    }
}

new WPIM_Public();
