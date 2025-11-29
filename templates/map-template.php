<?php
$settings = get_option('wpim_settings');
$logo = $settings['logo'] ?? '';
?>

<div class="wpim-map-wrapper">

    <?php if ($logo): ?>
        <div class="wpim-logo">
            <img src="<?php echo esc_url($logo); ?>" alt="Map Logo">
        </div>
    <?php endif; ?>

    <div id="wpim-sidebar">
        <div class="wpim-search">
            <i class="dashicons dashicons-search"></i>
            <input type="text" id="wpim-search-input" placeholder="Search locations...">
        </div>
    </div>

    <div id="wpim-map"></div>

</div>
