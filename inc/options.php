<?php
/**
 * Centralized Cyber Theme Options schema, sanitization, font registry, and CSS compiler.
 *
 * Shared by both Appearance → Cyber Theme (Theme Options) and Appearance → Customize
 * (WordPress Customizer) via a single `cyber_theme_options` option so settings never drift.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('CYBER_THEME_OPTIONS_KEY', 'cyber_theme_options');

/**
 * Curated font choices supporting System Sans + popular Google Fonts.
 *
 * @return array<string, array{label: string, stack: string, google: string}>
 */
function cyber_theme_font_choices(): array
{
    return [
        'system' => [
            'label'  => __('System UI (Fastest — Zero External Fonts)', 'cyber-theme'),
            'stack'  => 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, sans-serif',
            'google' => '',
        ],
        'inter' => [
            'label'  => 'Inter (Google Fonts)',
            'stack'  => '"Inter", -apple-system, BlinkMacSystemFont, sans-serif',
            'google' => 'Inter:wght@400;500;600;700;800',
        ],
        'plus-jakarta-sans' => [
            'label'  => 'Plus Jakarta Sans (Google Fonts)',
            'stack'  => '"Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, sans-serif',
            'google' => 'Plus+Jakarta+Sans:wght@400;500;600;700;800',
        ],
        'dm-sans' => [
            'label'  => 'DM Sans (Google Fonts)',
            'stack'  => '"DM Sans", -apple-system, BlinkMacSystemFont, sans-serif',
            'google' => 'DM+Sans:wght@400;500;600;700',
        ],
        'poppins' => [
            'label'  => 'Poppins (Google Fonts)',
            'stack'  => '"Poppins", -apple-system, BlinkMacSystemFont, sans-serif',
            'google' => 'Poppins:wght@400;500;600;700;800',
        ],
        'outfit' => [
            'label'  => 'Outfit (Google Fonts)',
            'stack'  => '"Outfit", -apple-system, BlinkMacSystemFont, sans-serif',
            'google' => 'Outfit:wght@400;500;600;700;800',
        ],
        'space-grotesk' => [
            'label'  => 'Space Grotesk (Google Fonts)',
            'stack'  => '"Space Grotesk", -apple-system, BlinkMacSystemFont, sans-serif',
            'google' => 'Space+Grotesk:wght@400;500;600;700',
        ],
        'playfair-display' => [
            'label'  => 'Playfair Display (Editorial Serif)',
            'stack'  => '"Playfair Display", Georgia, serif',
            'google' => 'Playfair+Display:wght@500;600;700;800',
        ],
        'merriweather' => [
            'label'  => 'Merriweather (Readable Serif)',
            'stack'  => '"Merriweather", Georgia, serif',
            'google' => 'Merriweather:wght@400;700',
        ],
    ];
}

/**
 * Default Cyber Theme options.
 *
 * @return array<string, mixed>
 */
function cyber_theme_default_options(): array
{
    return [
        // Brand & Colors
        'primary_color'        => '#2563eb',
        'secondary_color'      => '#7c3aed',
        'accent_color'         => '#06b6d4',
        'surface_color'        => '#ffffff',
        'text_color'           => '#0f172a',
        'sync_cb_globals'      => true,

        // Header & Layout
        'container_width'      => 1200,
        'wide_width'           => 1440,
        'sticky_header'        => true,
        'glass_header'         => true,
        'header_cta_enable'    => false,
        'header_cta_label'     => 'Get Started',
        'header_cta_url'       => '#',

        // Typography
        'heading_font'         => 'system',
        'body_font'            => 'system',
        'base_font_size'       => 16,

        // Blog & Reading
        'blog_columns'          => 3,
        'excerpt_length'        => 24,
        'show_reading_time'     => true,
        'show_reading_progress' => true,
        'show_related_posts'    => true,
        'show_post_meta'        => true,

        // Footer & Extras
        'footer_copyright'     => '© {year} {site}. Built with Cyber Theme.',
        'back_to_top'          => true,
        'custom_head_code'     => '',
        'custom_footer_code'   => '',
    ];
}

/**
 * Retrieve all theme options merged with defaults.
 *
 * @return array<string, mixed>
 */
function cyber_theme_get_options(): array
{
    $saved = get_option(CYBER_THEME_OPTIONS_KEY, []);
    if (! is_array($saved)) {
        $saved = [];
    }
    return array_merge(cyber_theme_default_options(), $saved);
}

/**
 * Retrieve a single theme option value.
 */
function cyber_theme_get_option(string $key, mixed $fallback = null): mixed
{
    $options = cyber_theme_get_options();
    if (array_key_exists($key, $options)) {
        return $options[$key];
    }
    return $fallback;
}

/**
 * Sanitize theme options payload (used by Settings API and Customizer).
 *
 * @param mixed $raw
 * @return array<string, mixed>
 */
function cyber_theme_sanitize_options(mixed $raw): array
{
    $defaults = cyber_theme_default_options();
    $existing = cyber_theme_get_options();
    $input    = is_array($raw) ? $raw : [];
    $fonts    = cyber_theme_font_choices();
    $clean    = $existing;

    // Colors
    foreach (['primary_color', 'secondary_color', 'accent_color', 'surface_color', 'text_color'] as $colorKey) {
        if (array_key_exists($colorKey, $input)) {
            $hex = sanitize_hex_color((string) $input[$colorKey]);
            $clean[$colorKey] = $hex ?: (string) $defaults[$colorKey];
        }
    }

    // Booleans
    $boolKeys = [
        'sync_cb_globals',
        'sticky_header',
        'glass_header',
        'header_cta_enable',
        'show_reading_time',
        'show_reading_progress',
        'show_related_posts',
        'show_post_meta',
        'back_to_top',
    ];
    foreach ($boolKeys as $bKey) {
        if (array_key_exists($bKey, $input)) {
            $clean[$bKey] = ! empty($input[$bKey]);
        }
    }

    // Numeric clamps
    if (array_key_exists('container_width', $input)) {
        $clean['container_width'] = max(900, min(1680, absint($input['container_width'])));
    }
    if (array_key_exists('wide_width', $input)) {
        $clean['wide_width'] = max(1080, min(1920, absint($input['wide_width'])));
    }
    if (array_key_exists('base_font_size', $input)) {
        $clean['base_font_size'] = max(14, min(22, absint($input['base_font_size'])));
    }
    if (array_key_exists('blog_columns', $input)) {
        $cols = absint($input['blog_columns']);
        $clean['blog_columns'] = in_array($cols, [1, 2, 3], true) ? $cols : 3;
    }
    if (array_key_exists('excerpt_length', $input)) {
        $clean['excerpt_length'] = max(8, min(80, absint($input['excerpt_length'])));
    }

    // Fonts
    foreach (['heading_font', 'body_font'] as $fontKey) {
        if (array_key_exists($fontKey, $input)) {
            $slug = sanitize_key((string) $input[$fontKey]);
            $clean[$fontKey] = array_key_exists($slug, $fonts) ? $slug : 'system';
        }
    }

    // Text & URLs
    if (array_key_exists('header_cta_label', $input)) {
        $clean['header_cta_label'] = sanitize_text_field((string) $input['header_cta_label']);
    }
    if (array_key_exists('header_cta_url', $input)) {
        $clean['header_cta_url'] = esc_url_raw((string) $input['header_cta_url']);
    }
    if (array_key_exists('footer_copyright', $input)) {
        $clean['footer_copyright'] = wp_kses_post((string) $input['footer_copyright']);
    }

    // Custom code snippets — strictly gated to users with unfiltered_html capability
    if (array_key_exists('custom_head_code', $input)) {
        $clean['custom_head_code'] = current_user_can('unfiltered_html')
            ? (string) $input['custom_head_code']
            : (string) ($existing['custom_head_code'] ?? '');
    }
    if (array_key_exists('custom_footer_code', $input)) {
        $clean['custom_footer_code'] = current_user_can('unfiltered_html')
            ? (string) $input['custom_footer_code']
            : (string) ($existing['custom_footer_code'] ?? '');
    }

    return $clean;
}

/**
 * Build a Google Fonts stylesheet URL if any selected theme font requires Google Fonts.
 */
function cyber_theme_get_google_fonts_url(): string
{
    $opts     = cyber_theme_get_options();
    $fonts    = cyber_theme_font_choices();
    $families = [];

    foreach (['heading_font', 'body_font'] as $k) {
        $slug = (string) ($opts[$k] ?? 'system');
        if (! empty($fonts[$slug]['google'])) {
            $families[] = 'family=' . $fonts[$slug]['google'];
        }
    }

    $families = array_unique($families);
    if ($families === []) {
        return '';
    }

    return 'https://fonts.googleapis.com/css2?' . implode('&', $families) . '&display=swap';
}

/**
 * Compile dynamic CSS from Cyber Theme Options + Customizer settings.
 */
function cyber_theme_compile_dynamic_css(): string
{
    $opts     = cyber_theme_get_options();
    $defaults = cyber_theme_default_options();
    $fonts    = cyber_theme_font_choices();

    $vars = [];

    // Emit color overrides only when customized away from defaults so Style Variations (Midnight/Emerald) remain intact when untouched!
    $colorMap = [
        'primary_color'   => '--wp--preset--color--primary',
        'secondary_color' => '--wp--preset--color--secondary',
        'accent_color'    => '--wp--preset--color--accent',
        'surface_color'   => '--wp--preset--color--surface',
        'text_color'      => '--wp--preset--color--ink',
    ];
    foreach ($colorMap as $optKey => $cssVar) {
        $val = (string) ($opts[$optKey] ?? '');
        if ($val !== '' && strtolower($val) !== strtolower((string) $defaults[$optKey])) {
            $vars[] = "{$cssVar}:{$val};";
        }
    }

    $containerW = (int) ($opts['container_width'] ?? 1200);
    $wideW      = (int) ($opts['wide_width'] ?? 1440);
    $baseSize   = (int) ($opts['base_font_size'] ?? 16);

    $vars[] = "--wp--style--global--content-size:{$containerW}px;";
    $vars[] = "--wp--style--global--wide-size:{$wideW}px;";
    $vars[] = "--cyber-base-font-size:{$baseSize}px;";

    $headingSlug = (string) ($opts['heading_font'] ?? 'system');
    $bodySlug    = (string) ($opts['body_font'] ?? 'system');
    if ($headingSlug !== 'system' && ! empty($fonts[$headingSlug]['stack'])) {
        $vars[] = '--wp--preset--font-family--heading:' . $fonts[$headingSlug]['stack'] . ';';
    }
    if ($bodySlug !== 'system' && ! empty($fonts[$bodySlug]['stack'])) {
        $vars[] = '--wp--preset--font-family--sans:' . $fonts[$bodySlug]['stack'] . ';';
    }

    $css = ':root{' . implode('', $vars) . "}\n";

    if ($baseSize !== 16) {
        $css .= "body{font-size:{$baseSize}px;}\n";
    }

    if (empty($opts['sticky_header'])) {
        $css .= ".cyber-site-header{position:relative;top:auto !important;}\n";
    }

    if (empty($opts['glass_header'])) {
        $css .= ".cyber-site-header{backdrop-filter:none;-webkit-backdrop-filter:none;background-color:var(--wp--preset--color--surface,#ffffff) !important;}\n";
    }

    $blogCols = (int) ($opts['blog_columns'] ?? 3);
    if ($blogCols !== 3) {
        $css .= "@media (min-width:782px){.wp-block-post-template.is-layout-grid{grid-template-columns:repeat({$blogCols},minmax(0,1fr)) !important;}}\n";
    }

    if (empty($opts['show_post_meta'])) {
        $css .= ".cyber-post-card .wp-block-post-date,.cyber-post-card .wp-block-post-author-name{display:none;}\n";
    }

    return $css;
}
