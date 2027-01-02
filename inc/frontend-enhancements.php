<?php
/**
 * Frontend enhancements driven by Cyber Theme Options, Customizer, and ACF page fields.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

// Excerpt word length honoring Theme Options.
add_filter('excerpt_length', static function (int $length): int {
    if (is_admin()) {
        return $length;
    }
    return (int) cyber_theme_get_option('excerpt_length', $length);
}, 20);

// Pass Cyber Theme dynamic CSS into Cyber Builder's visual editor iframe for true 1:1 parity.
add_filter('cyber_builder/editor/theme_global_css', static function (string $css): string {
    return $css . "\n" . cyber_theme_compile_dynamic_css();
}, 20);

// Render dynamic footer copyright text with {year} & {site} placeholders.
add_filter('render_block', static function (string $blockContent, array $block): string {
    if (is_admin()) {
        return $blockContent;
    }

    $blockName = $block['blockName'] ?? '';

    // Replace default footer copyright paragraph when present.
    if ($blockName === 'core/paragraph' && str_contains($blockContent, 'cyber-footer-copyright')) {
        $template = (string) cyber_theme_get_option('footer_copyright', '© {year} {site}.');
        $rendered = str_replace(
            ['{year}', '{site}'],
            [wp_date('Y'), get_bloginfo('name')],
            $template
        );
        return '<p class="cyber-footer-copyright has-ink-muted-color has-text-color has-xs-font-size">' . wp_kses_post($rendered) . '</p>';
    }

    // Inject optional Header CTA button inside the header navigation row.
    if ($blockName === 'core/template-part') {
        $attrs = is_array($block['attrs'] ?? null) ? $block['attrs'] : [];
        $slug  = strtolower((string) ($attrs['slug'] ?? ''));
        $area  = strtolower((string) ($attrs['area'] ?? ''));

        // Respect per-page ACF "Hide Site Header" / "Hide Site Footer" toggles.
        if (is_singular()) {
            $postId = get_queried_object_id();
            if (($area === 'header' || $slug === 'header') && cyber_theme_get_field('cyber_hide_header', $postId, false)) {
                return '';
            }
            if (($area === 'footer' || $slug === 'footer') && cyber_theme_get_field('cyber_hide_footer', $postId, false)) {
                return '';
            }
        }

        if (($area === 'header' || $slug === 'header') && cyber_theme_get_option('header_cta_enable', false)) {
            $label = trim((string) cyber_theme_get_option('header_cta_label', ''));
            $url   = (string) cyber_theme_get_option('header_cta_url', '#');
            if ($label !== '' && str_contains($blockContent, '</nav>')) {
                $ctaHtml = sprintf(
                    '<a class="cyber-header-cta" href="%s">%s</a>',
                    esc_url($url ?: '#'),
                    esc_html($label)
                );
                $blockContent = preg_replace('/<\/nav>/', '</nav>' . $ctaHtml, $blockContent, 1) ?: $blockContent;
            }
        }
    }

    // Show estimated reading time badge on single blog posts when enabled.
    if ($blockName === 'core/post-date' && is_singular('post') && cyber_theme_get_option('show_reading_time', true)) {
        $post = get_post(get_queried_object_id());
        if ($post instanceof WP_Post) {
            $words = str_word_count(wp_strip_all_tags($post->post_content));
            $mins  = max(1, (int) ceil($words / 220));
            $badge = sprintf(
                '<span class="cyber-reading-time">· %s</span>',
                esc_html(sprintf(_n('%d min read', '%d min read', $mins, 'cyber-theme'), $mins))
            );
            $blockContent .= $badge;
        }
    }

    // Append related posts grid below single blog post content when enabled.
    if ($blockName === 'core/post-content' && is_singular('post') && cyber_theme_get_option('show_related_posts', true)) {
        $relatedHtml = cyber_theme_render_related_posts(get_queried_object_id());
        if ($relatedHtml !== '') {
            $blockContent .= $relatedHtml;
        }
    }

    return $blockContent;
}, 20, 2);

/**
 * Render up to 3 related posts in the same category below a single blog post.
 */
function cyber_theme_render_related_posts(int $postId): string
{
    if ($postId <= 0) {
        return '';
    }

    $catIds = wp_get_post_categories($postId, ['fields' => 'ids']);
    $args   = [
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 3,
        'post__not_in'        => [$postId],
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ];
    if (is_array($catIds) && $catIds !== []) {
        $args['category__in'] = array_map('absint', $catIds);
    }

    $posts = get_posts($args);
    if ($posts === []) {
        return '';
    }

    ob_start();
    ?>
    <section class="cyber-related-posts" aria-label="<?php esc_attr_e('Related Articles', 'cyber-theme'); ?>">
        <h3 class="cyber-related-heading"><?php esc_html_e('Related Articles', 'cyber-theme'); ?></h3>
        <div class="cyber-related-grid">
            <?php foreach ($posts as $item) : ?>
                <article class="cyber-related-card">
                    <?php if (has_post_thumbnail($item->ID)) : ?>
                        <a class="cyber-related-thumb" href="<?php echo esc_url(get_permalink($item->ID)); ?>">
                            <?php echo get_the_post_thumbnail($item->ID, 'medium_large', ['loading' => 'lazy']); ?>
                        </a>
                    <?php endif; ?>
                    <div class="cyber-related-meta"><?php echo esc_html(get_the_date('', $item->ID)); ?></div>
                    <h4 class="cyber-related-title">
                        <a href="<?php echo esc_url(get_permalink($item->ID)); ?>"><?php echo esc_html(get_the_title($item->ID)); ?></a>
                    </h4>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

// Render slim reading progress bar at top of single blog posts when enabled.
add_action('wp_body_open', static function (): void {
    if (is_singular('post') && cyber_theme_get_option('show_reading_progress', true)) {
        echo '<div id="cyber-reading-progress" class="cyber-reading-progress" aria-hidden="true"></div>';
    }
}, 5);

// Render optional custom head code (saved only by unfiltered_html admins).
add_action('wp_head', static function (): void {
    $headCode = trim((string) cyber_theme_get_option('custom_head_code', ''));
    if ($headCode !== '') {
        echo "\n<!-- Cyber Theme Custom Head -->\n" . $headCode . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}, 99);

// Render floating Back-to-Top button + optional custom footer code.
add_action('wp_footer', static function (): void {
    if (cyber_theme_get_option('back_to_top', true)) {
        printf(
            '<button type="button" id="cyber-back-to-top" class="cyber-back-to-top" aria-label="%s" title="%s">↑</button>',
            esc_attr__('Back to top', 'cyber-theme'),
            esc_attr__('Back to top', 'cyber-theme')
        );
    }

    $footerCode = trim((string) cyber_theme_get_option('custom_footer_code', ''));
    if ($footerCode !== '') {
        echo "\n<!-- Cyber Theme Custom Footer -->\n" . $footerCode . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}, 90);
