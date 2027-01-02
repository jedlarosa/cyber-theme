<?php
/**
 * WordPress Customizer Integration (restores Appearance → Customize for Cyber Theme).
 *
 * All settings bind directly to `cyber_theme_options[...]` so Theme Options and
 * Customizer stay 100% synchronized with live preview support.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('customize_register', static function (WP_Customize_Manager $wp_customize): void {
    $defaults = cyber_theme_default_options();
    $fonts    = cyber_theme_font_choices();
    $fontOpts = [];
    foreach ($fonts as $slug => $meta) {
        $fontOpts[$slug] = $meta['label'];
    }

    $wp_customize->add_panel('cyber_theme_panel', [
        'title'       => __('Cyber Theme Options', 'cyber-theme'),
        'description' => __('Customize brand colors, container widths, header, typography, blog layout, and footer with instant live preview.', 'cyber-theme'),
        'priority'    => 25,
    ]);

    // 1. Brand & Colors
    $wp_customize->add_section('cyber_theme_colors', [
        'title'    => __('Brand & Colors', 'cyber-theme'),
        'panel'    => 'cyber_theme_panel',
        'priority' => 10,
    ]);

    $colorFields = [
        'primary_color'   => __('Primary Brand Color', 'cyber-theme'),
        'secondary_color' => __('Secondary Color', 'cyber-theme'),
        'accent_color'    => __('Accent Color', 'cyber-theme'),
        'surface_color'   => __('Page Surface Background', 'cyber-theme'),
        'text_color'      => __('Primary Text Color', 'cyber-theme'),
    ];
    foreach ($colorFields as $key => $label) {
        $settingId = CYBER_THEME_OPTIONS_KEY . "[{$key}]";
        $wp_customize->add_setting($settingId, [
            'type'              => 'option',
            'capability'        => 'edit_theme_options',
            'default'           => $defaults[$key],
            'transport'         => 'postMessage',
            'sanitize_callback' => 'sanitize_hex_color',
        ]);
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, "cyber_theme_{$key}", [
            'label'    => $label,
            'section'  => 'cyber_theme_colors',
            'settings' => $settingId,
        ]));
    }

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[sync_cb_globals]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['sync_cb_globals'],
        'sanitize_callback' => 'rest_sanitize_boolean',
    ]);
    $wp_customize->add_control('cyber_theme_sync_cb_globals', [
        'type'        => 'checkbox',
        'label'       => __('Sync with Cyber Builder Global Styles', 'cyber-theme'),
        'description' => __('Automatically inherit customized colors & fonts from Cyber Builder Global Design System.', 'cyber-theme'),
        'section'     => 'cyber_theme_colors',
        'settings'    => CYBER_THEME_OPTIONS_KEY . '[sync_cb_globals]',
    ]);

    // 2. Header & Layout
    $wp_customize->add_section('cyber_theme_layout', [
        'title'    => __('Header & Layout', 'cyber-theme'),
        'panel'    => 'cyber_theme_panel',
        'priority' => 20,
    ]);

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[container_width]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['container_width'],
        'transport'         => 'postMessage',
        'sanitize_callback' => static fn ($v): int => max(900, min(1680, absint($v))),
    ]);
    $wp_customize->add_control('cyber_theme_container_width', [
        'type'        => 'number',
        'label'       => __('Container Max Width (px)', 'cyber-theme'),
        'section'     => 'cyber_theme_layout',
        'settings'    => CYBER_THEME_OPTIONS_KEY . '[container_width]',
        'input_attrs' => ['min' => 900, 'max' => 1680, 'step' => 20],
    ]);

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[wide_width]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['wide_width'],
        'transport'         => 'postMessage',
        'sanitize_callback' => static fn ($v): int => max(1080, min(1920, absint($v))),
    ]);
    $wp_customize->add_control('cyber_theme_wide_width', [
        'type'        => 'number',
        'label'       => __('Wide Alignment Width (px)', 'cyber-theme'),
        'section'     => 'cyber_theme_layout',
        'settings'    => CYBER_THEME_OPTIONS_KEY . '[wide_width]',
        'input_attrs' => ['min' => 1080, 'max' => 1920, 'step' => 20],
    ]);

    foreach ([
        'sticky_header'     => [__('Enable Sticky Header', 'cyber-theme'), 'postMessage'],
        'glass_header'      => [__('Enable Glass Backdrop Blur on Header', 'cyber-theme'), 'postMessage'],
        'header_cta_enable' => [__('Show Header Action Button (CTA)', 'cyber-theme'), 'refresh'],
    ] as $bKey => [$bLabel, $transport]) {
        $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . "[{$bKey}]", [
            'type'              => 'option',
            'capability'        => 'edit_theme_options',
            'default'           => $defaults[$bKey],
            'transport'         => $transport,
            'sanitize_callback' => 'rest_sanitize_boolean',
        ]);
        $wp_customize->add_control("cyber_theme_{$bKey}", [
            'type'     => 'checkbox',
            'label'    => $bLabel,
            'section'  => 'cyber_theme_layout',
            'settings' => CYBER_THEME_OPTIONS_KEY . "[{$bKey}]",
        ]);
    }

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[header_cta_label]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['header_cta_label'],
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('cyber_theme_header_cta_label', [
        'type'     => 'text',
        'label'    => __('Header CTA Button Text', 'cyber-theme'),
        'section'  => 'cyber_theme_layout',
        'settings' => CYBER_THEME_OPTIONS_KEY . '[header_cta_label]',
    ]);

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[header_cta_url]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['header_cta_url'],
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control('cyber_theme_header_cta_url', [
        'type'     => 'url',
        'label'    => __('Header CTA Button URL', 'cyber-theme'),
        'section'  => 'cyber_theme_layout',
        'settings' => CYBER_THEME_OPTIONS_KEY . '[header_cta_url]',
    ]);

    // 3. Typography
    $wp_customize->add_section('cyber_theme_typography', [
        'title'    => __('Typography', 'cyber-theme'),
        'panel'    => 'cyber_theme_panel',
        'priority' => 30,
    ]);

    foreach ([
        'heading_font' => __('Heading Font Family', 'cyber-theme'),
        'body_font'    => __('Body Font Family', 'cyber-theme'),
    ] as $fKey => $fLabel) {
        $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . "[{$fKey}]", [
            'type'              => 'option',
            'capability'        => 'edit_theme_options',
            'default'           => $defaults[$fKey],
            'sanitize_callback' => static fn ($v): string => array_key_exists(sanitize_key((string) $v), $fonts) ? sanitize_key((string) $v) : 'system',
        ]);
        $wp_customize->add_control("cyber_theme_{$fKey}", [
            'type'     => 'select',
            'label'    => $fLabel,
            'section'  => 'cyber_theme_typography',
            'settings' => CYBER_THEME_OPTIONS_KEY . "[{$fKey}]",
            'choices'  => $fontOpts,
        ]);
    }

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[base_font_size]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['base_font_size'],
        'transport'         => 'postMessage',
        'sanitize_callback' => static fn ($v): int => max(14, min(22, absint($v))),
    ]);
    $wp_customize->add_control('cyber_theme_base_font_size', [
        'type'        => 'number',
        'label'       => __('Base Body Font Size (px)', 'cyber-theme'),
        'section'     => 'cyber_theme_typography',
        'settings'    => CYBER_THEME_OPTIONS_KEY . '[base_font_size]',
        'input_attrs' => ['min' => 14, 'max' => 22, 'step' => 1],
    ]);

    // 4. Blog & Reading
    $wp_customize->add_section('cyber_theme_blog', [
        'title'    => __('Blog & Archive', 'cyber-theme'),
        'panel'    => 'cyber_theme_panel',
        'priority' => 40,
    ]);

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[blog_columns]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['blog_columns'],
        'transport'         => 'postMessage',
        'sanitize_callback' => static fn ($v): int => in_array(absint($v), [1, 2, 3], true) ? absint($v) : 3,
    ]);
    $wp_customize->add_control('cyber_theme_blog_columns', [
        'type'     => 'select',
        'label'    => __('Archive Grid Columns', 'cyber-theme'),
        'section'  => 'cyber_theme_blog',
        'settings' => CYBER_THEME_OPTIONS_KEY . '[blog_columns]',
        'choices'  => [
            1 => __('1 Column (Editorial List)', 'cyber-theme'),
            2 => __('2 Columns', 'cyber-theme'),
            3 => __('3 Columns (Default Grid)', 'cyber-theme'),
        ],
    ]);

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[excerpt_length]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['excerpt_length'],
        'sanitize_callback' => static fn ($v): int => max(8, min(80, absint($v))),
    ]);
    $wp_customize->add_control('cyber_theme_excerpt_length', [
        'type'        => 'number',
        'label'       => __('Excerpt Word Length', 'cyber-theme'),
        'section'     => 'cyber_theme_blog',
        'settings'    => CYBER_THEME_OPTIONS_KEY . '[excerpt_length]',
        'input_attrs' => ['min' => 8, 'max' => 80, 'step' => 2],
    ]);

    foreach ([
        'show_reading_time'     => __('Show Estimated Reading Time on Posts', 'cyber-theme'),
        'show_reading_progress' => __('Show Reading Progress Bar on Posts', 'cyber-theme'),
        'show_related_posts'    => __('Show Related Posts Below Single Articles', 'cyber-theme'),
        'show_post_meta'        => __('Show Author & Date on Post Cards', 'cyber-theme'),
    ] as $bk => $bl) {
        $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . "[{$bk}]", [
            'type'              => 'option',
            'capability'        => 'edit_theme_options',
            'default'           => $defaults[$bk],
            'sanitize_callback' => 'rest_sanitize_boolean',
        ]);
        $wp_customize->add_control("cyber_theme_{$bk}", [
            'type'     => 'checkbox',
            'label'    => $bl,
            'section'  => 'cyber_theme_blog',
            'settings' => CYBER_THEME_OPTIONS_KEY . "[{$bk}]",
        ]);
    }

    // 5. Footer & Utilities
    $wp_customize->add_section('cyber_theme_footer', [
        'title'    => __('Footer & Utilities', 'cyber-theme'),
        'panel'    => 'cyber_theme_panel',
        'priority' => 50,
    ]);

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[footer_copyright]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['footer_copyright'],
        'transport'         => 'postMessage',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('cyber_theme_footer_copyright', [
        'type'        => 'text',
        'label'       => __('Footer Copyright Text', 'cyber-theme'),
        'description' => __('Supports {year} and {site} dynamic tokens.', 'cyber-theme'),
        'section'     => 'cyber_theme_footer',
        'settings'    => CYBER_THEME_OPTIONS_KEY . '[footer_copyright]',
    ]);

    $wp_customize->add_setting(CYBER_THEME_OPTIONS_KEY . '[back_to_top]', [
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'default'           => $defaults['back_to_top'],
        'sanitize_callback' => 'rest_sanitize_boolean',
    ]);
    $wp_customize->add_control('cyber_theme_back_to_top', [
        'type'     => 'checkbox',
        'label'    => __('Show Floating Back-to-Top Button', 'cyber-theme'),
        'section'  => 'cyber_theme_footer',
        'settings' => CYBER_THEME_OPTIONS_KEY . '[back_to_top]',
    ]);
});

add_action('customize_preview_init', static function (): void {
    wp_enqueue_script(
        'cyber-theme-customizer-preview',
        CYBER_THEME_URI . 'assets/js/customizer-preview.js',
        ['customize-preview'],
        CYBER_THEME_VERSION,
        true
    );
});
