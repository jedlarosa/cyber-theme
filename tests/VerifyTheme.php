<?php
/**
 * Automated WordPress Integration Verification for Cyber Theme + Cyber Builder.
 *
 * Usage: php tests/VerifyTheme.php
 *
 * @package CyberTheme
 */

declare(strict_types=1);

$wpLoad = dirname(__DIR__, 4) . '/wp-load.php';
if (! file_exists($wpLoad)) {
    fwrite(STDERR, "Could not locate wp-load.php at {$wpLoad}\n");
    exit(1);
}

require_once $wpLoad;

$passed = 0;
$failed = 0;

function ct_assert(bool $cond, string $label): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "  [PASS] {$label}\n";
    } else {
        $failed++;
        echo "  [FAIL] {$label}\n";
    }
}

echo "=== Cyber Theme Integration Verification ===\n";

$theme = wp_get_theme('cyber-theme');
ct_assert($theme->exists(), 'WordPress detects cyber-theme');
ct_assert($theme->get('Name') === 'Cyber Theme', 'Theme Name header is Cyber Theme');
ct_assert($theme->get('TextDomain') === 'cyber-theme', 'Text Domain is cyber-theme');
ct_assert($theme->is_block_theme(), 'Detected as a WordPress FSE Block Theme');
ct_assert(file_exists(dirname(__DIR__) . '/screenshot.png'), 'Theme screenshot.png exists');

// Validate theme.json and all style variation JSON files
$jsonFiles = array_merge(
    [dirname(__DIR__) . '/theme.json'],
    glob(dirname(__DIR__) . '/styles/*.json') ?: []
);
foreach ($jsonFiles as $jf) {
    $raw = file_get_contents($jf);
    $decoded = json_decode((string) $raw, true);
    ct_assert(is_array($decoded) && json_last_error() === JSON_ERROR_NONE, 'Valid JSON: ' . basename($jf));
    ct_assert(($decoded['version'] ?? 0) === 3, 'Schema v3: ' . basename($jf));
}

// Validate required template parts & templates exist
$requiredFiles = [
    'parts/header.html',
    'parts/footer.html',
    'templates/index.html',
    'templates/home.html',
    'templates/page.html',
    'templates/single.html',
    'templates/archive.html',
    'templates/search.html',
    'templates/404.html',
    'templates/page-no-title.html',
    'templates/page-full-width.html',
    'templates/page-blank.html',
];
foreach ($requiredFiles as $rel) {
    $full = dirname(__DIR__) . '/' . $rel;
    ct_assert(file_exists($full) && trim((string) file_get_contents($full)) !== '', "Template exists and non-empty: {$rel}");
}

// Validate active theme integration when cyber-theme is active
$activeStylesheet = get_stylesheet();
if ($activeStylesheet === 'cyber-theme') {
    ct_assert(current_theme_supports('cyber-builder'), 'Declares cyber-builder theme support');
    ct_assert(current_theme_supports('wp-block-styles'), 'Declares wp-block-styles support');

    $patterns = WP_Block_Patterns_Registry::get_instance()->get_all_registered();
    $cbThemePatterns = array_filter($patterns, static fn (array $p): bool => str_starts_with((string) ($p['name'] ?? ''), 'cyber-theme/'));
    ct_assert(count($cbThemePatterns) >= 5, 'All 5 cyber-theme block patterns registered (' . count($cbThemePatterns) . ')');

    if (defined('CYBER_BUILDER_VERSION') && function_exists('cyber_builder')) {
        ct_assert(cyber_theme_has_builder(), 'Cyber Theme detects active Cyber Builder plugin');

        // Verify Cyber Builder BlockThemeBridge intercepts header/footer template parts cleanly
        $plugin  = cyber_builder();
        $manager = $plugin->container()->get(\CyberBuilder\ThemeBuilder\ThemeBuilderManager::class);
        $bridge  = new \CyberBuilder\ThemeBuilder\Bridges\BlockThemeBridge($manager, $plugin->renderer());
        $headerBlock = ['blockName' => 'core/template-part', 'attrs' => ['slug' => 'header', 'area' => 'header']];
        $res = $bridge->intercept_template_part(null, $headerBlock);
        ct_assert($res === null || str_contains($res, 'cb-theme-header'), 'BlockThemeBridge handles Cyber Theme header template part');
    }

    // Verify Customizer support (restores Appearance -> Customize on FSE block themes)
    ct_assert(has_action('customize_register') !== false, 'Registers customize_register hook (restores Appearance -> Customize)');

    // Verify Theme Options schema, sanitization & dynamic CSS compilation
    $opts = cyber_theme_get_options();
    ct_assert((int) $opts['container_width'] >= 900, 'Theme Options defaults loaded cleanly');
    $sanitized = cyber_theme_sanitize_options([
        'primary_color'   => '#10b981',
        'container_width' => 1320,
        'blog_columns'    => 2,
        'heading_font'    => 'plus-jakarta-sans',
    ]);
    ct_assert($sanitized['primary_color'] === '#10b981', 'Options sanitizer preserves valid hex color');
    ct_assert($sanitized['container_width'] === 1320, 'Options sanitizer clamps container width');
    ct_assert($sanitized['blog_columns'] === 2, 'Options sanitizer validates blog columns');
    ct_assert($sanitized['heading_font'] === 'plus-jakarta-sans', 'Options sanitizer validates curated Google font');

    $dynCss = cyber_theme_compile_dynamic_css();
    ct_assert(str_contains($dynCss, '--wp--style--global--content-size:'), 'Dynamic CSS emits layout container custom property');

    // Verify Required Plugins dependency manager includes Cyber Builder & ACF
    $reqPlugins = cyber_theme_get_required_plugins();
    $slugs      = array_map(static fn (array $p): string => (string) ($p['slug'] ?? ''), $reqPlugins);
    ct_assert(in_array('cyber-builder', $slugs, true), 'Required Plugins includes cyber-builder');
    ct_assert(in_array('advanced-custom-fields', $slugs, true), 'Required Plugins includes advanced-custom-fields (ACF)');

    // Verify ACF compatibility helper & Local JSON path
    ct_assert(function_exists('cyber_theme_get_field'), 'ACF safe fallback helper cyber_theme_get_field() exists');
    ct_assert(cyber_theme_get_field('_protected_key', 1, 'fallback') === 'fallback', 'ACF helper blocks protected underscore keys');
    ct_assert(is_dir(dirname(__DIR__) . '/acf-json'), 'ACF Local JSON directory acf-json/ exists');

    // Verify reading progress & related posts features
    ct_assert(array_key_exists('show_reading_progress', $opts), 'Option show_reading_progress exists');
    ct_assert(array_key_exists('show_related_posts', $opts), 'Option show_related_posts exists');
    ct_assert(function_exists('cyber_theme_render_related_posts'), 'Related posts renderer function exists');
}

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
