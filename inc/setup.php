<?php
/**
 * Theme setup, supports, and block pattern categories.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', static function (): void {
    load_theme_textdomain('cyber-theme', CYBER_THEME_DIR . 'languages');

    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('style.css');

    // Declare first-class support for the Cyber Builder plugin.
    add_theme_support('cyber-builder', [
        'theme-builder'     => true,
        'global-tokens'     => true,
        'full-width-canvas' => true,
    ]);
});

add_action('init', static function (): void {
    register_block_pattern_category('cyber-theme', [
        'label'       => __('Cyber Theme', 'cyber-theme'),
        'description' => __('Modern responsive sections designed for Cyber Theme and Cyber Builder.', 'cyber-theme'),
    ]);
});
