<?php
if (!defined('ABSPATH')) exit;

class WPIM_Settings {

    public static function init() {
        add_action('admin_init', [ __CLASS__, 'register_settings' ]);
    }

    public static function register_settings() {

        register_setting(
            'wpim_settings_group',
            'wpim_settings',
            [
                'sanitize_callback' => [ __CLASS__, 'sanitize' ]
            ]
        );

        add_settings_section(
            'wpim_main_section',
            __('Map Display Settings', 'wp-interactive-maps'),
            '__return_false',
            'wpim_settings_page'
        );

        self::add_field('primary_color', 'Primary Color', 'color');
        self::add_field('secondary_color', 'Secondary Color', 'color');
        self::add_field('highlight_color', 'Highlight Color', 'color');
        self::add_field('logo', 'Upload Logo', 'media');
        self::add_field('shortcode_info', 'Shortcode', 'shortcode');
        self::add_field('instructions', 'Template Instructions', 'message');
    }

    private static function add_field( $id, $label, $type ) {
        add_settings_field(
            $id,
            $label,
            [ __CLASS__, 'render_field' ],
            'wpim_settings_page',
            'wpim_main_section',
            [
                'id'    => $id,
                'type'  => $type
            ]
        );
    }

    public static function sanitize( $input ) {
        return [
            'primary_color'   => sanitize_hex_color( $input['primary_color'] ?? '#ffcc00' ),
            'secondary_color' => sanitize_hex_color( $input['secondary_color'] ?? '#000000' ),
            'highlight_color' => sanitize_hex_color( $input['highlight_color'] ?? '#ffffff' ),
            'logo'            => esc_url_raw( $input['logo'] ?? '' ),
        ];
    }

    public static function render_field( $args ) {
        $options = get_option('wpim_settings');
        $id = $args['id'];
        $value = $options[$id] ?? '';

        switch ($args['type']) {

            case 'color':
                echo "<input type='text' name='wpim_settings[$id]' value='$value' class='wpim-color-field' />";
                break;

            case 'media':
                echo "
                    <input type='text' name='wpim_settings[$id]' id='wpim_$id' value='$value' class='regular-text' />
                    <button class='button wpim-upload' data-target='wpim_$id'>Upload</button>
                ";
                break;

            case 'shortcode':
                echo "<input type='text' readonly value='[wp_interactive_map]' class='regular-text'>";
                break;

            case 'message':
                echo "<p>Copy <code>map-template.php</code> into your theme at:<br>
                      <code>/your-theme/wp-interactive-maps/</code></p>";
                break;
        }
    }
}

WPIM_Settings::init();
