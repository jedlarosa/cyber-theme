<?php
/**
 * Theme stylesheet loading (lightweight and zero-bloat).
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style(
        'cyber-theme-style',
        get_stylesheet_uri(),
        [],
        CYBER_THEME_VERSION
    );

    if (defined('CYBER_BUILDER_VERSION')) {
        wp_enqueue_style(
            'cyber-theme-cb-compat',
            CYBER_THEME_URI . 'assets/css/cyber-builder.css',
            ['cyber-theme-style'],
            CYBER_THEME_VERSION
        );
    }
});
