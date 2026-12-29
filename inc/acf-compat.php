<?php
/**
 * Advanced Custom Fields (ACF / ACF Pro) integration for Cyber Theme.
 *
 * - Enables ACF Local JSON sync inside `cyber-theme/acf-json/`.
 * - Registers a built-in "Cyber Theme: Page Display Options" field group when ACF is active.
 * - Provides a safe `cyber_theme_get_field()` wrapper that degrades gracefully if ACF is inactive.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Check whether ACF (Free or Pro) is active.
 */
function cyber_theme_has_acf(): bool
{
    return class_exists('ACF') || function_exists('get_field');
}

/**
 * Safely retrieve an ACF field value with graceful fallback to standard post meta.
 */
function cyber_theme_get_field(string $selector, int|string|false $postId = false, mixed $default = ''): mixed
{
    if ($selector === '' || str_starts_with($selector, '_')) {
        return $default;
    }

    if (function_exists('get_field')) {
        $val = get_field($selector, $postId);
        return ($val !== null && $val !== false && $val !== '') ? $val : $default;
    }

    if (is_numeric($postId) && (int) $postId > 0) {
        $meta = get_post_meta((int) $postId, sanitize_key($selector), true);
        return ($meta !== '' && $meta !== false && $meta !== null) ? $meta : $default;
    }

    return $default;
}

// Configure ACF Local JSON save path inside cyber-theme/acf-json.
add_filter('acf/settings/save_json', static function (): string {
    return CYBER_THEME_DIR . 'acf-json';
});

// Configure ACF Local JSON load paths.
add_filter('acf/settings/load_json', static function (array $paths): array {
    $paths[] = CYBER_THEME_DIR . 'acf-json';
    return $paths;
});

// Register built-in "Cyber Theme: Page Display Options" field group when ACF is active.
add_action('acf/init', static function (): void {
    if (! function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'      => 'group_cyber_theme_page_options',
        'title'    => __('Cyber Theme: Page Display Options', 'cyber-theme'),
        'position' => 'side',
        'fields'   => [
            [
                'key'           => 'field_cyber_hero_eyebrow',
                'label'         => __('Hero Eyebrow Label', 'cyber-theme'),
                'name'          => 'cyber_hero_eyebrow',
                'type'          => 'text',
                'instructions'  => __('Bindable in Cyber Builder via ACF Field dynamic tag.', 'cyber-theme'),
            ],
            [
                'key'           => 'field_cyber_page_subtitle',
                'label'         => __('Page Subtitle', 'cyber-theme'),
                'name'          => 'cyber_page_subtitle',
                'type'          => 'textarea',
                'rows'          => 2,
                'instructions'  => __('Optional subtitle bindable via Cyber Builder ACF Dynamic Tags.', 'cyber-theme'),
            ],
            [
                'key'           => 'field_cyber_hide_header',
                'label'         => __('Hide Site Header', 'cyber-theme'),
                'name'          => 'cyber_hide_header',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 0,
            ],
            [
                'key'           => 'field_cyber_hide_footer',
                'label'         => __('Hide Site Footer', 'cyber-theme'),
                'name'          => 'cyber_hide_footer',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 0,
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'page',
                ],
            ],
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'post',
                ],
            ],
        ],
    ]);
});
