<?php
/**
 * Appearance → Cyber Theme Options Dashboard (Tabbed Settings UI).
 *
 * Synchronizes directly with WordPress Customizer via `cyber_theme_options`,
 * includes Required Plugins 1-click management (Cyber Builder + ACF), and
 * provides Export / Reset tools.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

add_action('admin_init', static function (): void {
    register_setting(
        'cyber_theme_options_group',
        CYBER_THEME_OPTIONS_KEY,
        [
            'type'              => 'array',
            'sanitize_callback' => 'cyber_theme_sanitize_options',
            'default'           => cyber_theme_default_options(),
        ]
    );

    // Handle Reset to Defaults action.
    if (
        isset($_POST['cyber_theme_action']) &&
        $_POST['cyber_theme_action'] === 'reset_options' &&
        current_user_can('edit_theme_options')
    ) {
        check_admin_referer('cyber_theme_reset_options');
        update_option(CYBER_THEME_OPTIONS_KEY, cyber_theme_default_options());
        wp_safe_redirect(add_query_arg(['page' => 'cyber-theme-options', 'tab' => 'tools', 'reset' => '1'], admin_url('themes.php')));
        exit;
    }

    // Handle Import Options JSON action.
    if (
        isset($_POST['cyber_theme_action']) &&
        $_POST['cyber_theme_action'] === 'import_options' &&
        current_user_can('edit_theme_options')
    ) {
        check_admin_referer('cyber_theme_import_options');
        $rawJson = isset($_POST['cyber_theme_import_json']) ? trim(wp_unslash((string) $_POST['cyber_theme_import_json'])) : '';
        $decoded = json_decode($rawJson, true);
        $payload = is_array($decoded) && isset($decoded['options']) && is_array($decoded['options'])
            ? $decoded['options']
            : (is_array($decoded) ? $decoded : null);

        if ($payload !== null) {
            update_option(CYBER_THEME_OPTIONS_KEY, cyber_theme_sanitize_options($payload));
            wp_safe_redirect(add_query_arg(['page' => 'cyber-theme-options', 'tab' => 'tools', 'imported' => '1'], admin_url('themes.php')));
            exit;
        }
        wp_safe_redirect(add_query_arg(['page' => 'cyber-theme-options', 'tab' => 'tools', 'import_error' => '1'], admin_url('themes.php')));
        exit;
    }

    // Handle JSON Export download.
    if (
        isset($_GET['cyber_theme_export']) &&
        $_GET['cyber_theme_export'] === '1' &&
        current_user_can('edit_theme_options')
    ) {
        check_admin_referer('cyber_theme_export_options');
        nocache_headers();
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="cyber-theme-options.json"');
        echo wp_json_encode([
            'theme'   => 'cyber-theme',
            'version' => CYBER_THEME_VERSION,
            'options' => cyber_theme_get_options(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }
});

add_action('admin_menu', static function (): void {
    add_theme_page(
        __('Cyber Theme Options', 'cyber-theme'),
        __('Cyber Theme Options', 'cyber-theme'),
        'edit_theme_options',
        'cyber-theme-options',
        'cyber_theme_render_options_page'
    );
});

/**
 * Render the tabbed Appearance → Cyber Theme Options admin page.
 */
function cyber_theme_render_options_page(): void
{
    if (! current_user_can('edit_theme_options')) {
        return;
    }

    $opts           = cyber_theme_get_options();
    $fonts          = cyber_theme_font_choices();
    $missingPlugins = cyber_theme_get_missing_required_plugins();
    $allPlugins     = cyber_theme_get_required_plugins();
    $activeTab      = isset($_GET['tab']) ? sanitize_key((string) $_GET['tab']) : 'general';
    $validTabs      = ['general', 'design', 'blog', 'plugins', 'tools'];
    if (! in_array($activeTab, $validTabs, true)) {
        $activeTab = 'general';
    }

    $customizeUrl  = admin_url('customize.php?autofocus[panel]=cyber_theme_panel');
    $siteEditorUrl = admin_url('site-editor.php');
    $cbDashUrl     = admin_url('admin.php?page=cyber-builder');
    $cbThemeUrl    = admin_url('admin.php?page=cyber-builder-theme-builder');
    $exportUrl     = wp_nonce_url(admin_url('themes.php?page=cyber-theme-options&cyber_theme_export=1'), 'cyber_theme_export_options');
    ?>
    <div class="wrap" style="max-width:1040px;">
        <div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 100%);color:#ffffff;padding:28px 32px;border-radius:14px;margin:16px 0 20px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;">
            <div>
                <span style="display:inline-block;padding:3px 10px;border-radius:999px;background:rgba(56,189,248,0.2);color:#38bdf8;font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;">
                    <?php echo esc_html(sprintf(__('Cyber Theme v%s · Companion Theme', 'cyber-theme'), CYBER_THEME_VERSION)); ?>
                </span>
                <h1 style="color:#ffffff;margin:8px 0 6px;font-size:26px;font-weight:800;">
                    <?php esc_html_e('Cyber Theme Options', 'cyber-theme'); ?>
                </h1>
                <p style="color:#cbd5e1;margin:0;font-size:13.5px;max-width:560px;">
                    <?php esc_html_e('Configure colors, layout, typography, blog cards, and required plugins. Every setting syncs live with Appearance → Customize and Cyber Builder.', 'cyber-theme'); ?>
                </p>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <a href="<?php echo esc_url($customizeUrl); ?>" class="button button-primary button-large">
                    <?php esc_html_e('Open Live Customizer', 'cyber-theme'); ?>
                </a>
                <?php if (cyber_theme_has_builder()) : ?>
                    <a href="<?php echo esc_url($cbDashUrl); ?>" class="button button-large">
                        <?php esc_html_e('Cyber Builder', 'cyber-theme'); ?>
                    </a>
                <?php endif; ?>
                <a href="<?php echo esc_url($siteEditorUrl); ?>" class="button button-large">
                    <?php esc_html_e('Site Editor', 'cyber-theme'); ?>
                </a>
            </div>
        </div>

        <?php if (isset($_GET['settings-updated']) && $_GET['settings-updated'] === 'true') : ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Cyber Theme options saved.', 'cyber-theme'); ?></p></div>
        <?php endif; ?>
        <?php if (isset($_GET['reset']) && $_GET['reset'] === '1') : ?>
            <div class="notice notice-info is-dismissible"><p><?php esc_html_e('Cyber Theme options restored to defaults.', 'cyber-theme'); ?></p></div>
        <?php endif; ?>
        <?php if (isset($_GET['imported']) && $_GET['imported'] === '1') : ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Cyber Theme options imported and applied cleanly.', 'cyber-theme'); ?></p></div>
        <?php endif; ?>
        <?php if (isset($_GET['import_error']) && $_GET['import_error'] === '1') : ?>
            <div class="notice notice-error is-dismissible"><p><?php esc_html_e('Invalid JSON payload. Please paste a valid exported Cyber Theme options JSON file.', 'cyber-theme'); ?></p></div>
        <?php endif; ?>

        <nav class="nav-tab-wrapper" style="margin-bottom:20px;">
            <?php
            $tabs = [
                'general' => __('General & Layout', 'cyber-theme'),
                'design'  => __('Design & Typography', 'cyber-theme'),
                'blog'    => __('Blog & Reading', 'cyber-theme'),
                'plugins' => __('Required Plugins', 'cyber-theme'),
                'tools'   => __('Tools & Shortcuts', 'cyber-theme'),
            ];
            foreach ($tabs as $slug => $label) :
                $tabUrl = admin_url('themes.php?page=cyber-theme-options&tab=' . $slug);
                $badge  = ($slug === 'plugins' && count($missingPlugins) > 0)
                    ? ' <span style="display:inline-block;background:#dc2626;color:#fff;border-radius:999px;padding:0 7px;font-size:11px;margin-left:4px;">' . count($missingPlugins) . '</span>'
                    : '';
                ?>
                <a href="<?php echo esc_url($tabUrl); ?>" class="nav-tab <?php echo $activeTab === $slug ? 'nav-tab-active' : ''; ?>">
                    <?php echo esc_html($label); ?><?php echo $badge; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (in_array($activeTab, ['general', 'design', 'blog'], true)) : ?>
            <form method="post" action="options.php" style="background:#ffffff;border:1px solid #d8e1ec;border-radius:12px;padding:24px;">
                <?php settings_fields('cyber_theme_options_group'); ?>

                <?php if ($activeTab === 'general') : ?>
                    <h2 style="margin-top:0;"><?php esc_html_e('Layout & Header Settings', 'cyber-theme'); ?></h2>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><label for="ct-container-width"><?php esc_html_e('Container Max Width (px)', 'cyber-theme'); ?></label></th>
                            <td>
                                <input id="ct-container-width" type="number" min="900" max="1680" step="20" name="cyber_theme_options[container_width]" value="<?php echo esc_attr((string) $opts['container_width']); ?>" class="small-text" />
                                <p class="description"><?php esc_html_e('Default: 1200px (matches Cyber Builder container default).', 'cyber-theme'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="ct-wide-width"><?php esc_html_e('Wide Max Width (px)', 'cyber-theme'); ?></label></th>
                            <td>
                                <input id="ct-wide-width" type="number" min="1080" max="1920" step="20" name="cyber_theme_options[wide_width]" value="<?php echo esc_attr((string) $opts['wide_width']); ?>" class="small-text" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e('Header Behavior', 'cyber-theme'); ?></th>
                            <td>
                                <input type="hidden" name="cyber_theme_options[sticky_header]" value="0" />
                                <label style="display:block;margin-bottom:8px;">
                                    <input type="checkbox" name="cyber_theme_options[sticky_header]" value="1" <?php checked(! empty($opts['sticky_header'])); ?> />
                                    <?php esc_html_e('Enable sticky top header on scroll', 'cyber-theme'); ?>
                                </label>
                                <input type="hidden" name="cyber_theme_options[glass_header]" value="0" />
                                <label style="display:block;">
                                    <input type="checkbox" name="cyber_theme_options[glass_header]" value="1" <?php checked(! empty($opts['glass_header'])); ?> />
                                    <?php esc_html_e('Enable frosted glass backdrop blur on header', 'cyber-theme'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e('Header CTA Button', 'cyber-theme'); ?></th>
                            <td>
                                <input type="hidden" name="cyber_theme_options[header_cta_enable]" value="0" />
                                <label style="display:block;margin-bottom:10px;">
                                    <input type="checkbox" name="cyber_theme_options[header_cta_enable]" value="1" <?php checked(! empty($opts['header_cta_enable'])); ?> />
                                    <?php esc_html_e('Display a primary call-to-action button in the header', 'cyber-theme'); ?>
                                </label>
                                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                                    <input type="text" name="cyber_theme_options[header_cta_label]" value="<?php echo esc_attr((string) $opts['header_cta_label']); ?>" placeholder="<?php esc_attr_e('Button Text', 'cyber-theme'); ?>" class="regular-text" style="max-width:220px;" />
                                    <input type="url" name="cyber_theme_options[header_cta_url]" value="<?php echo esc_attr((string) $opts['header_cta_url']); ?>" placeholder="https://example.com/contact" class="regular-text" style="max-width:300px;" />
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="ct-copyright"><?php esc_html_e('Footer Copyright Text', 'cyber-theme'); ?></label></th>
                            <td>
                                <input id="ct-copyright" type="text" name="cyber_theme_options[footer_copyright]" value="<?php echo esc_attr((string) $opts['footer_copyright']); ?>" class="large-text" />
                                <p class="description"><?php esc_html_e('Use {year} for the current year and {site} for your site title.', 'cyber-theme'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e('Floating Back-to-Top Button', 'cyber-theme'); ?></th>
                            <td>
                                <input type="hidden" name="cyber_theme_options[back_to_top]" value="0" />
                                <label>
                                    <input type="checkbox" name="cyber_theme_options[back_to_top]" value="1" <?php checked(! empty($opts['back_to_top'])); ?> />
                                    <?php esc_html_e('Show smooth scroll-to-top button after scrolling down', 'cyber-theme'); ?>
                                </label>
                            </td>
                        </tr>
                        <?php if (current_user_can('unfiltered_html')) : ?>
                            <tr>
                                <th scope="row"><label for="ct-head-code"><?php esc_html_e('Custom Head Code', 'cyber-theme'); ?></label></th>
                                <td>
                                    <textarea id="ct-head-code" name="cyber_theme_options[custom_head_code]" rows="3" class="large-text code" placeholder="<!-- Optional meta tags or analytics snippet -->"><?php echo esc_textarea((string) $opts['custom_head_code']); ?></textarea>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="ct-footer-code"><?php esc_html_e('Custom Footer Code', 'cyber-theme'); ?></label></th>
                                <td>
                                    <textarea id="ct-footer-code" name="cyber_theme_options[custom_footer_code]" rows="3" class="large-text code" placeholder="<!-- Optional footer snippet -->"><?php echo esc_textarea((string) $opts['custom_footer_code']); ?></textarea>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                <?php elseif ($activeTab === 'design') : ?>
                    <h2 style="margin-top:0;"><?php esc_html_e('Brand Colors & Typography', 'cyber-theme'); ?></h2>
                    <table class="form-table" role="presentation">
                        <?php
                        $colorRows = [
                            'primary_color'   => __('Primary Brand Color', 'cyber-theme'),
                            'secondary_color' => __('Secondary Color', 'cyber-theme'),
                            'accent_color'    => __('Accent Color', 'cyber-theme'),
                            'surface_color'   => __('Surface Background', 'cyber-theme'),
                            'text_color'      => __('Primary Text Color', 'cyber-theme'),
                        ];
                        foreach ($colorRows as $ck => $cl) :
                            ?>
                            <tr>
                                <th scope="row"><label for="ct-<?php echo esc_attr($ck); ?>"><?php echo esc_html($cl); ?></label></th>
                                <td>
                                    <input id="ct-<?php echo esc_attr($ck); ?>" type="color" name="cyber_theme_options[<?php echo esc_attr($ck); ?>]" value="<?php echo esc_attr((string) $opts[$ck]); ?>" style="width:48px;height:34px;vertical-align:middle;" />
                                    <code style="margin-left:8px;"><?php echo esc_html((string) $opts[$ck]); ?></code>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <th scope="row"><?php esc_html_e('Cyber Builder Token Sync', 'cyber-theme'); ?></th>
                            <td>
                                <input type="hidden" name="cyber_theme_options[sync_cb_globals]" value="0" />
                                <label>
                                    <input type="checkbox" name="cyber_theme_options[sync_cb_globals]" value="1" <?php checked(! empty($opts['sync_cb_globals'])); ?> />
                                    <?php esc_html_e('Automatically harmonize colors & fonts with Cyber Builder Global Styles (--cb-*)', 'cyber-theme'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="ct-heading-font"><?php esc_html_e('Heading Font', 'cyber-theme'); ?></label></th>
                            <td>
                                <select id="ct-heading-font" name="cyber_theme_options[heading_font]" class="regular-text">
                                    <?php foreach ($fonts as $slug => $meta) : ?>
                                        <option value="<?php echo esc_attr($slug); ?>" <?php selected($opts['heading_font'], $slug); ?>><?php echo esc_html($meta['label']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="ct-body-font"><?php esc_html_e('Body Font', 'cyber-theme'); ?></label></th>
                            <td>
                                <select id="ct-body-font" name="cyber_theme_options[body_font]" class="regular-text">
                                    <?php foreach ($fonts as $slug => $meta) : ?>
                                        <option value="<?php echo esc_attr($slug); ?>" <?php selected($opts['body_font'], $slug); ?>><?php echo esc_html($meta['label']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="ct-font-size"><?php esc_html_e('Base Body Font Size (px)', 'cyber-theme'); ?></label></th>
                            <td>
                                <input id="ct-font-size" type="number" min="14" max="22" name="cyber_theme_options[base_font_size]" value="<?php echo esc_attr((string) $opts['base_font_size']); ?>" class="small-text" />
                            </td>
                        </tr>
                    </table>
                <?php elseif ($activeTab === 'blog') : ?>
                    <h2 style="margin-top:0;"><?php esc_html_e('Blog & Archive Display', 'cyber-theme'); ?></h2>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><label for="ct-blog-cols"><?php esc_html_e('Archive Post Grid Columns', 'cyber-theme'); ?></label></th>
                            <td>
                                <select id="ct-blog-cols" name="cyber_theme_options[blog_columns]">
                                    <option value="1" <?php selected((int) $opts['blog_columns'], 1); ?>><?php esc_html_e('1 Column', 'cyber-theme'); ?></option>
                                    <option value="2" <?php selected((int) $opts['blog_columns'], 2); ?>><?php esc_html_e('2 Columns', 'cyber-theme'); ?></option>
                                    <option value="3" <?php selected((int) $opts['blog_columns'], 3); ?>><?php esc_html_e('3 Columns (Default)', 'cyber-theme'); ?></option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="ct-excerpt"><?php esc_html_e('Excerpt Length (words)', 'cyber-theme'); ?></label></th>
                            <td>
                                <input id="ct-excerpt" type="number" min="8" max="80" name="cyber_theme_options[excerpt_length]" value="<?php echo esc_attr((string) $opts['excerpt_length']); ?>" class="small-text" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e('Reading Experience', 'cyber-theme'); ?></th>
                            <td>
                                <input type="hidden" name="cyber_theme_options[show_reading_time]" value="0" />
                                <label style="display:block;margin-bottom:8px;">
                                    <input type="checkbox" name="cyber_theme_options[show_reading_time]" value="1" <?php checked(! empty($opts['show_reading_time'])); ?> />
                                    <?php esc_html_e('Show estimated reading time badge on single blog posts', 'cyber-theme'); ?>
                                </label>
                                <input type="hidden" name="cyber_theme_options[show_reading_progress]" value="0" />
                                <label style="display:block;margin-bottom:8px;">
                                    <input type="checkbox" name="cyber_theme_options[show_reading_progress]" value="1" <?php checked(! empty($opts['show_reading_progress'])); ?> />
                                    <?php esc_html_e('Show top reading progress bar on single blog posts', 'cyber-theme'); ?>
                                </label>
                                <input type="hidden" name="cyber_theme_options[show_related_posts]" value="0" />
                                <label style="display:block;margin-bottom:8px;">
                                    <input type="checkbox" name="cyber_theme_options[show_related_posts]" value="1" <?php checked(! empty($opts['show_related_posts'])); ?> />
                                    <?php esc_html_e('Show related posts grid below single articles', 'cyber-theme'); ?>
                                </label>
                                <input type="hidden" name="cyber_theme_options[show_post_meta]" value="0" />
                                <label style="display:block;">
                                    <input type="checkbox" name="cyber_theme_options[show_post_meta]" value="1" <?php checked(! empty($opts['show_post_meta'])); ?> />
                                    <?php esc_html_e('Show post date & author on archive cards', 'cyber-theme'); ?>
                                </label>
                            </td>
                        </tr>
                    </table>
                <?php endif; ?>

                <?php submit_button(__('Save Cyber Theme Options', 'cyber-theme')); ?>
            </form>

        <?php elseif ($activeTab === 'plugins') : ?>
            <div style="background:#ffffff;border:1px solid #d8e1ec;border-radius:12px;padding:24px;">
                <h2 style="margin-top:0;"><?php esc_html_e('Required & Companion Plugins', 'cyber-theme'); ?></h2>
                <p style="color:#475569;margin-top:0;">
                    <?php esc_html_e('Install and activate the required companion plugins below for the complete Cyber Theme + Cyber Builder + ACF experience.', 'cyber-theme'); ?>
                </p>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;margin-top:16px;">
                    <?php foreach ($allPlugins as $plugin) :
                        $state = cyber_theme_get_plugin_status($plugin);
                        $badgeColor = $state['status'] === 'active' ? '#16a34a' : ($state['status'] === 'installed' ? '#d97706' : '#dc2626');
                        $badgeBg    = $state['status'] === 'active' ? '#f0fdf4' : ($state['status'] === 'installed' ? '#fffbeb' : '#fef2f2');
                        $badgeText  = $state['status'] === 'active'
                            ? __('Active', 'cyber-theme')
                            : ($state['status'] === 'installed' ? __('Installed (Inactive)', 'cyber-theme') : __('Not Installed', 'cyber-theme'));
                        ?>
                        <div style="border:1px solid #e2e8f0;border-radius:10px;padding:18px;display:flex;flex-direction:column;gap:10px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                <strong style="font-size:15px;color:#0f172a;"><?php echo esc_html((string) $plugin['name']); ?></strong>
                                <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700;color:<?php echo esc_attr($badgeColor); ?>;background:<?php echo esc_attr($badgeBg); ?>;">
                                    <?php echo esc_html($badgeText); ?>
                                </span>
                            </div>
                            <p style="margin:0;color:#475569;font-size:13px;line-height:1.5;flex:1;">
                                <?php echo esc_html((string) $plugin['description']); ?>
                            </p>
                            <div style="display:flex;align-items:center;gap:8px;margin-top:4px;">
                                <?php if ($state['status'] === 'active') : ?>
                                    <span class="button button-disabled" style="pointer-events:none;">✓ <?php esc_html_e('Ready', 'cyber-theme'); ?></span>
                                <?php elseif ($state['status'] === 'installed' && $state['activate_url'] !== '') : ?>
                                    <a href="<?php echo esc_url($state['activate_url']); ?>" class="button button-primary">
                                        <?php esc_html_e('Activate Plugin', 'cyber-theme'); ?>
                                    </a>
                                <?php elseif ($state['status'] === 'missing' && $state['install_url'] !== '') : ?>
                                    <a href="<?php echo esc_url($state['install_url']); ?>" class="button button-primary">
                                        <?php esc_html_e('Install Now', 'cyber-theme'); ?>
                                    </a>
                                <?php endif; ?>
                                <?php if (! empty($plugin['info_url'])) : ?>
                                    <a href="<?php echo esc_url((string) $plugin['info_url']); ?>" target="_blank" rel="noopener noreferrer" class="button">
                                        <?php esc_html_e('Details', 'cyber-theme'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php else : ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;">
                <div style="background:#ffffff;border:1px solid #d8e1ec;border-radius:12px;padding:22px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('Quick Launchers', 'cyber-theme'); ?></h2>
                    <p style="color:#475569;font-size:13px;"><?php esc_html_e('Jump straight into visual customization tools.', 'cyber-theme'); ?></p>
                    <p style="display:flex;flex-wrap:wrap;gap:8px;">
                        <a href="<?php echo esc_url($customizeUrl); ?>" class="button button-primary"><?php esc_html_e('Live Customizer', 'cyber-theme'); ?></a>
                        <a href="<?php echo esc_url($siteEditorUrl); ?>" class="button"><?php esc_html_e('Site Editor (FSE)', 'cyber-theme'); ?></a>
                        <?php if (cyber_theme_has_builder()) : ?>
                            <a href="<?php echo esc_url($cbThemeUrl); ?>" class="button"><?php esc_html_e('Cyber Theme Builder', 'cyber-theme'); ?></a>
                        <?php endif; ?>
                    </p>
                </div>

                <div style="background:#ffffff;border:1px solid #d8e1ec;border-radius:12px;padding:22px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('Export, Import & Reset Options', 'cyber-theme'); ?></h2>
                    <p style="color:#475569;font-size:13px;"><?php esc_html_e('Transfer your Cyber Theme configuration via JSON or restore factory defaults.', 'cyber-theme'); ?></p>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px;">
                        <a href="<?php echo esc_url($exportUrl); ?>" class="button"><?php esc_html_e('Export Options JSON', 'cyber-theme'); ?></a>
                        <form method="post" onsubmit="return confirm('Reset all Cyber Theme options back to defaults?');">
                            <?php wp_nonce_field('cyber_theme_reset_options'); ?>
                            <input type="hidden" name="cyber_theme_action" value="reset_options" />
                            <button type="submit" class="button button-link-delete"><?php esc_html_e('Reset to Defaults', 'cyber-theme'); ?></button>
                        </form>
                    </div>
                    <form method="post">
                        <?php wp_nonce_field('cyber_theme_import_options'); ?>
                        <input type="hidden" name="cyber_theme_action" value="import_options" />
                        <textarea name="cyber_theme_import_json" rows="4" class="large-text code" placeholder='{"options": {"primary_color": "#2563eb"}}'></textarea>
                        <p style="margin:8px 0 0;">
                            <button type="submit" class="button button-secondary"><?php esc_html_e('Import Options JSON', 'cyber-theme'); ?></button>
                        </p>
                    </form>
                </div>

                <div style="background:#ffffff;border:1px solid #d8e1ec;border-radius:12px;padding:22px;">
                    <h2 style="margin-top:0;font-size:16px;"><?php esc_html_e('ACF Local JSON & Dynamic Tags', 'cyber-theme'); ?></h2>
                    <p style="color:#475569;font-size:13px;">
                        <?php
                        if (cyber_theme_has_acf()) {
                            esc_html_e('ACF is active! Local JSON sync is enabled at cyber-theme/acf-json and Page Display Options are ready in the editor.', 'cyber-theme');
                        } else {
                            esc_html_e('Install and activate ACF from the Required Plugins tab to unlock Page Display Options, Local JSON sync, and ACF Dynamic Tags in Cyber Builder.', 'cyber-theme');
                        }
                        ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
}
