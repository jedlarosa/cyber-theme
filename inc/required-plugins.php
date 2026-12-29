<?php
/**
 * Required & Recommended Plugin Dependency Manager for Cyber Theme.
 *
 * Requires Cyber Builder and Advanced Custom Fields (ACF / ACF Pro) with native
 * WordPress 1-click Install & Activate workflows and a dismissible admin notice.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Return the list of required/recommended plugins for Cyber Theme.
 *
 * @return array<int, array<string, mixed>>
 */
function cyber_theme_get_required_plugins(): array
{
    $plugins = [
        [
            'name'        => 'Cyber Builder',
            'slug'        => 'cyber-builder',
            'files'       => ['cyber-builder/cyber-builder.php'],
            'required'    => true,
            'source'      => 'local',
            'info_url'    => 'https://github.com/jedlarosa/cyber-builder',
            'description' => __('Visual drag-and-drop website builder, Flexbox & CSS Grid layouts, Theme Builder, and Global Design System.', 'cyber-theme'),
        ],
        [
            'name'        => 'Advanced Custom Fields (ACF)',
            'slug'        => 'advanced-custom-fields',
            'files'       => [
                'advanced-custom-fields-pro/acf.php',
                'advanced-custom-fields/acf.php',
            ],
            'required'    => true,
            'source'      => 'wporg',
            'info_url'    => 'https://wordpress.org/plugins/advanced-custom-fields/',
            'description' => __('Powers custom page fields, per-page header/footer overrides, Local JSON syncing, and ACF Dynamic Tags in Cyber Builder.', 'cyber-theme'),
        ],
    ];

    /**
     * Allow child themes or companion plugins to register additional dependencies.
     *
     * @param array<int, array<string, mixed>> $plugins
     */
    return (array) apply_filters('cyber_theme_required_plugins', $plugins);
}

/**
 * Resolve installation and activation status for a plugin descriptor.
 *
 * @param array<string, mixed> $plugin
 * @return array{status: 'active'|'installed'|'missing', file: string, install_url: string, activate_url: string}
 */
function cyber_theme_get_plugin_status(array $plugin): array
{
    if (! function_exists('get_plugins')) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    $allPlugins   = get_plugins();
    $files        = is_array($plugin['files'] ?? null) ? $plugin['files'] : [];
    $slug         = sanitize_key((string) ($plugin['slug'] ?? ''));
    $matchedFile  = '';
    $status       = 'missing';

    foreach ($files as $file) {
        if (is_plugin_active($file)) {
            $matchedFile = $file;
            $status      = 'active';
            break;
        }
        if (isset($allPlugins[$file])) {
            $matchedFile = $file;
            $status      = 'installed';
        }
    }

    $installUrl = ($plugin['source'] ?? '') === 'wporg' && $slug !== '' && current_user_can('install_plugins')
        ? wp_nonce_url(
            self_admin_url('update.php?action=install-plugin&plugin=' . rawurlencode($slug)),
            'install-plugin_' . $slug
        )
        : '';

    $activateUrl = $matchedFile !== '' && $status === 'installed' && current_user_can('activate_plugins')
        ? wp_nonce_url(
            self_admin_url('plugins.php?action=activate&plugin=' . rawurlencode($matchedFile)),
            'activate-plugin_' . $matchedFile
        )
        : '';

    return [
        'status'       => $status,
        'file'         => $matchedFile,
        'install_url'  => $installUrl,
        'activate_url' => $activateUrl,
    ];
}

/**
 * Return any required plugins that are missing or inactive.
 *
 * @return array<int, array<string, mixed>>
 */
function cyber_theme_get_missing_required_plugins(): array
{
    $missing = [];
    foreach (cyber_theme_get_required_plugins() as $plugin) {
        if (empty($plugin['required'])) {
            continue;
        }
        $state = cyber_theme_get_plugin_status($plugin);
        if ($state['status'] !== 'active') {
            $missing[] = array_merge($plugin, ['state' => $state]);
        }
    }
    return $missing;
}

/**
 * Handle per-user dismissal of the required plugins notice.
 */
add_action('admin_init', static function (): void {
    if (
        empty($_GET['cyber_theme_dismiss_plugins']) ||
        ! current_user_can('edit_theme_options')
    ) {
        return;
    }

    $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field(wp_unslash((string) $_GET['_wpnonce'])) : '';
    if (wp_verify_nonce($nonce, 'cyber_theme_dismiss_plugins_notice')) {
        update_user_meta(get_current_user_id(), 'cyber_theme_plugins_notice_dismissed', CYBER_THEME_VERSION);
        wp_safe_redirect(remove_query_arg(['cyber_theme_dismiss_plugins', '_wpnonce']));
        exit;
    }
});

/**
 * Display a clear, actionable admin notice when required plugins (like ACF or Cyber Builder) are missing/inactive.
 */
add_action('admin_notices', static function (): void {
    if (! current_user_can('install_plugins') && ! current_user_can('activate_plugins')) {
        return;
    }

    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen && in_array($screen->id, ['appearance_page_cyber-theme-options', 'update'], true)) {
        return;
    }

    if (get_user_meta(get_current_user_id(), 'cyber_theme_plugins_notice_dismissed', true) === CYBER_THEME_VERSION) {
        return;
    }

    $missing = cyber_theme_get_missing_required_plugins();
    if ($missing === []) {
        return;
    }

    $names      = array_map(static fn (array $p): string => (string) $p['name'], $missing);
    $manageUrl  = admin_url('themes.php?page=cyber-theme-options&tab=plugins');
    $dismissUrl = wp_nonce_url(
        add_query_arg('cyber_theme_dismiss_plugins', '1'),
        'cyber_theme_dismiss_plugins_notice'
    );
    ?>
    <div class="notice notice-warning is-dismissible" style="padding:14px 16px;">
        <p style="margin:0 0 10px;">
            <strong><?php esc_html_e('Cyber Theme requires the following plugin(s):', 'cyber-theme'); ?></strong>
            <?php echo esc_html(implode(', ', $names)); ?>.
        </p>
        <p style="margin:0;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <?php foreach ($missing as $item) : ?>
                <?php if ($item['state']['status'] === 'installed' && $item['state']['activate_url'] !== '') : ?>
                    <a href="<?php echo esc_url($item['state']['activate_url']); ?>" class="button button-primary">
                        <?php echo esc_html(sprintf(__('Activate %s', 'cyber-theme'), $item['name'])); ?>
                    </a>
                <?php elseif ($item['state']['status'] === 'missing' && $item['state']['install_url'] !== '') : ?>
                    <a href="<?php echo esc_url($item['state']['install_url']); ?>" class="button button-primary">
                        <?php echo esc_html(sprintf(__('Install %s Now', 'cyber-theme'), $item['name'])); ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
            <a href="<?php echo esc_url($manageUrl); ?>" class="button">
                <?php esc_html_e('Manage Required Plugins', 'cyber-theme'); ?>
            </a>
            <a href="<?php echo esc_url($dismissUrl); ?>" style="margin-left:6px;text-decoration:none;">
                <?php esc_html_e('Dismiss notice', 'cyber-theme'); ?>
            </a>
        </p>
    </div>
    <?php
});
