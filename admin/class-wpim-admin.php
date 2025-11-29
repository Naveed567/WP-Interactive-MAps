<?php
if (!defined('ABSPATH')) exit;

class WPIM_Admin {

    public function __construct() {
        add_action('admin_menu', [ $this, 'menu' ]);
        add_action('admin_enqueue_scripts', [ $this, 'assets' ]);
    }

    public function menu() {
        add_menu_page(
            __('WP Interactive Maps', 'wp-interactive-maps'),
            __('WP Interactive Maps', 'wp-interactive-maps'),
            'manage_options',
            'wpim-settings',
            [ $this, 'settings_page' ],
            'dashicons-location-alt',
            65
        );
    }

    public function assets($hook) {
        if ($hook !== 'toplevel_page_wpim-settings') return;

        wp_enqueue_style('wpim-admin', WPIM_URL . 'admin/admin.css', [], WPIM_VERSION);
        wp_enqueue_script('wpim-admin', WPIM_URL . 'admin/admin.js', ['jquery'], WPIM_VERSION, true);

        wp_enqueue_media();
    }

    public function settings_page() {
        ?>
        <div class="wrap">
            <h1>WP Interactive Maps — Settings</h1>

            <form method="post" action="options.php">
                <?php
                    settings_fields('wpim_settings_group');
                    do_settings_sections('wpim_settings_page');
                    submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

new WPIM_Admin();
