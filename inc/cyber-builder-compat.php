<?php
/**
 * Deep integration bridge between Cyber Theme and the Cyber Builder plugin.
 *
 * Synchronizes Cyber Builder Global Design System CSS custom properties (--cb-*)
 * with WordPress FSE theme tokens when enabled in Theme Options.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Determine whether the Cyber Builder plugin is currently active.
 */
function cyber_theme_has_builder(): bool
{
    return defined('CYBER_BUILDER_VERSION') && function_exists('cyber_builder');
}

/**
 * Add helper body classes when Cyber Builder or ACF is active.
 *
 * @param string[] $classes
 * @return string[]
 */
add_filter('body_class', static function (array $classes): array {
    if (cyber_theme_has_builder()) {
        $classes[] = 'cyber-theme-cb-active';
    }
    if (cyber_theme_has_acf()) {
        $classes[] = 'cyber-theme-acf-active';
    }
    return $classes;
});

/**
 * Harmonize Cyber Builder's Global Design System tokens (--cb-*) with Cyber Theme
 * when sync_cb_globals is enabled and the user saved customized Cyber Builder Global Styles.
 */
add_action('wp_enqueue_scripts', static function (): void {
    if (! cyber_theme_has_builder() || ! cyber_theme_get_option('sync_cb_globals', true)) {
        return;
    }

    $tokens = get_option('cb_global_styles', null);
    if (! is_array($tokens)) {
        return;
    }

    $opts     = cyber_theme_get_options();
    $defaults = cyber_theme_default_options();
    $vars     = [];

    // Only pull Cyber Builder global tokens for colors/fonts not explicitly overridden in Cyber Theme Options/Customizer.
    $colorBridges = [
        'primary_color'   => ['--wp--preset--color--primary', 'var(--cb-color-primary, #2563eb)'],
        'secondary_color' => ['--wp--preset--color--secondary', 'var(--cb-color-secondary, #7c3aed)'],
        'accent_color'    => ['--wp--preset--color--accent', 'var(--cb-color-accent, #06b6d4)'],
    ];
    foreach ($colorBridges as $optKey => [$wpVar, $cbExpr]) {
        if (strtolower((string) ($opts[$optKey] ?? '')) === strtolower((string) $defaults[$optKey])) {
            $vars[] = "{$wpVar}:{$cbExpr};";
        }
    }

    if (($opts['heading_font'] ?? 'system') === 'system') {
        $vars[] = '--wp--preset--font-family--heading:var(--cb-font-heading, Inter, system-ui, sans-serif);';
    }
    if (($opts['body_font'] ?? 'system') === 'system') {
        $vars[] = '--wp--preset--font-family--sans:var(--cb-font-body, Inter, system-ui, sans-serif);';
    }

    if ($vars !== []) {
        wp_add_inline_style('cyber-theme-cb-compat', ':root{' . implode('', $vars) . '}');
    }
}, 25);
