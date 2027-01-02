<?php
/**
 * Theme stylesheet & conditional asset loading (lightweight and zero-bloat).
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', static function (): void {
    $googleFontsUrl = cyber_theme_get_google_fonts_url();
    if ($googleFontsUrl !== '') {
        wp_enqueue_style('cyber-theme-google-fonts', $googleFontsUrl, [], null);
    }

    wp_enqueue_style(
        'cyber-theme-style',
        get_stylesheet_uri(),
        [],
        CYBER_THEME_VERSION
    );

    $dynamicCss = cyber_theme_compile_dynamic_css();
    if ($dynamicCss !== '') {
        wp_add_inline_style('cyber-theme-style', $dynamicCss);
    }

    if (defined('CYBER_BUILDER_VERSION')) {
        wp_enqueue_style(
            'cyber-theme-cb-compat',
            CYBER_THEME_URI . 'assets/css/cyber-builder.css',
            ['cyber-theme-style'],
            CYBER_THEME_VERSION
        );
    }

    $needsThemeJs = (bool) cyber_theme_get_option('back_to_top', true)
        || (is_singular('post') && (bool) cyber_theme_get_option('show_reading_progress', true));

    if ($needsThemeJs) {
        wp_enqueue_script(
            'cyber-theme-utils',
            CYBER_THEME_URI . 'assets/js/theme.js',
            [],
            CYBER_THEME_VERSION,
            true
        );
    }
});
