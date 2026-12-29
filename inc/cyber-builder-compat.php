<?php
/**
 * Deep integration bridge between Cyber Theme and the Cyber Builder plugin.
 *
 * Synchronizes Cyber Builder Global Design System CSS custom properties (--cb-*)
 * with WordPress FSE theme tokens, provides clean full-width page support, and
 * adds a lightweight Appearance → Cyber Theme companion overview screen.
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
 * Add helper body classes when Cyber Builder is active.
 *
 * @param string[] $classes
 * @return string[]
 */
add_filter('body_class', static function (array $classes): array {
    if (cyber_theme_has_builder()) {
        $classes[] = 'cyber-theme-cb-active';
    }
    return $classes;
});

/**
 * Harmonize Cyber Builder's Global Design System tokens (--cb-*) with Cyber Theme
 * when the plugin is active and the user customizes global colors/fonts.
 */
add_action('wp_enqueue_scripts', static function (): void {
    if (! cyber_theme_has_builder()) {
        return;
    }

    $tokens = get_option('cb_global_styles', null);
    if (! is_array($tokens)) {
        return;
    }

    // Only emit token overrides if the user explicitly saved customized Cyber Builder Global Styles.
    $css = ':root{'
        . '--wp--preset--color--primary:var(--cb-color-primary, #2563eb);'
        . '--wp--preset--color--secondary:var(--cb-color-secondary, #7c3aed);'
        . '--wp--preset--color--accent:var(--cb-color-accent, #06b6d4);'
        . '--wp--preset--font-family--heading:var(--cb-font-heading, Inter, system-ui, sans-serif);'
        . '--wp--preset--font-family--sans:var(--cb-font-body, Inter, system-ui, sans-serif);'
        . '}';

    wp_add_inline_style('cyber-theme-cb-compat', $css);
}, 25);

/**
 * Register a clean Appearance → Cyber Theme welcome & quick-launch screen.
 */
add_action('admin_menu', static function (): void {
    add_theme_page(
        __('Cyber Theme', 'cyber-theme'),
        __('Cyber Theme', 'cyber-theme'),
        'edit_theme_options',
        'cyber-theme-info',
        'cyber_theme_render_info_page'
    );
});

/**
 * Render the Appearance → Cyber Theme companion dashboard.
 */
function cyber_theme_render_info_page(): void
{
    if (! current_user_can('edit_theme_options')) {
        return;
    }

    $builderActive = cyber_theme_has_builder();
    $siteEditorUrl = admin_url('site-editor.php');
    $cbDashboard   = admin_url('admin.php?page=cyber-builder');
    $cbThemeBldr   = admin_url('admin.php?page=cyber-builder-theme-builder');
    $newPageUrl    = admin_url('post-new.php?post_type=page');
    ?>
    <div class="wrap" style="max-width:960px;">
        <div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 100%);color:#ffffff;padding:32px;border-radius:14px;margin:16px 0 24px;">
            <span style="display:inline-block;padding:4px 10px;border-radius:999px;background:rgba(56,189,248,0.2);color:#38bdf8;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;">
                <?php echo esc_html(sprintf(__('Cyber Theme v%s · FSE Block Theme', 'cyber-theme'), CYBER_THEME_VERSION)); ?>
            </span>
            <h1 style="color:#ffffff;margin:10px 0 8px;font-size:28px;font-weight:800;">
                <?php esc_html_e('Welcome to Cyber Theme', 'cyber-theme'); ?>
            </h1>
            <p style="color:#cbd5e1;font-size:15px;margin:0 0 20px;max-width:680px;">
                <?php esc_html_e('Built from the ground up as the fast, zero-conflict companion theme for Cyber Builder and WordPress Full Site Editing.', 'cyber-theme'); ?>
            </p>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <?php if ($builderActive) : ?>
                    <a href="<?php echo esc_url($cbDashboard); ?>" class="button button-primary button-hero">
                        <?php esc_html_e('Open Cyber Builder', 'cyber-theme'); ?>
                    </a>
                    <a href="<?php echo esc_url($cbThemeBldr); ?>" class="button button-hero">
                        <?php esc_html_e('Visual Theme Builder', 'cyber-theme'); ?>
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url(admin_url('plugins.php')); ?>" class="button button-primary button-hero">
                        <?php esc_html_e('Activate Cyber Builder Plugin', 'cyber-theme'); ?>
                    </a>
                <?php endif; ?>
                <a href="<?php echo esc_url($siteEditorUrl); ?>" class="button button-hero">
                    <?php esc_html_e('Customize in Site Editor', 'cyber-theme'); ?>
                </a>
                <a href="<?php echo esc_url($newPageUrl); ?>" class="button button-hero">
                    <?php esc_html_e('Create New Page', 'cyber-theme'); ?>
                </a>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;">
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('Cyber Builder Status', 'cyber-theme'); ?></h2>
                <p style="color:#475569;">
                    <?php
                    if ($builderActive) {
                        echo esc_html(sprintf(__('Connected to Cyber Builder v%s. Header, Footer, Single, Archive, Search, and 404 Theme Builder bridges are active.', 'cyber-theme'), CYBER_BUILDER_VERSION));
                    } else {
                        esc_html_e('Cyber Builder plugin is not active. Cyber Theme works great standalone as a modern WordPress Block Theme, and unlocks visual drag-and-drop building once Cyber Builder is activated.', 'cyber-theme');
                    }
                    ?>
                </p>
            </div>
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('Synced Design Tokens', 'cyber-theme'); ?></h2>
                <p style="color:#475569;">
                    <?php esc_html_e('Primary colors, typography, container widths (1200px / 1440px), and spacing scale align cleanly with Cyber Builder Global Styles (--cb-*).', 'cyber-theme'); ?>
                </p>
            </div>
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
                <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('Style Variations & Templates', 'cyber-theme'); ?></h2>
                <p style="color:#475569;">
                    <?php esc_html_e('Switch between Cyber Light, Cyber Midnight (Dark), and Emerald Editorial in the Site Editor, or choose Full Width / Blank Canvas / No Title page templates.', 'cyber-theme'); ?>
                </p>
            </div>
        </div>
    </div>
    <?php
}
