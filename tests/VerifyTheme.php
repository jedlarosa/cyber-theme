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
}

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
