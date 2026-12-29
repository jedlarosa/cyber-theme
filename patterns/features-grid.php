<?php
/**
 * Title: 3-Column Feature Cards
 * Slug: cyber-theme/features-grid
 * Categories: cyber-theme, columns, featured
 * Keywords: features, cards, grid, services
 * Viewport Width: 1280
 *
 * @package CyberTheme
 */

declare(strict_types=1);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div id="features" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"textAlign":"center","level":2,"fontSize":"2xl"} -->
	<h2 class="wp-block-heading has-text-align-center has-2xl-font-size"><?php esc_html_e('Everything You Need to Ship Faster', 'cyber-theme'); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"ink-muted","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<p class="has-text-align-center has-ink-muted-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--40)"><?php esc_html_e('Clean typography, synced global tokens, and seamless Theme Builder compatibility out of the box.', 'cyber-theme'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"style":{"spacing":{"padding":{"top":"1.75rem","right":"1.5rem","bottom":"1.75rem","left":"1.5rem"}},"border":{"width":"1px","radius":"14px"}},"borderColor":"border","backgroundColor":"surface-muted"} -->
		<div class="wp-block-column has-border-color has-border-border-color has-surface-muted-background-color has-background" style="border-width:1px;border-radius:14px;padding-top:1.75rem;padding-right:1.5rem;padding-bottom:1.75rem;padding-left:1.5rem">
			<!-- wp:heading {"level":3,"fontSize":"lg"} -->
			<h3 class="wp-block-heading has-lg-font-size"><?php esc_html_e('Lightning Performance', 'cyber-theme'); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"sm"} -->
			<p class="has-ink-muted-color has-text-color has-sm-font-size"><?php esc_html_e('Zero jQuery, zero bloated CSS frameworks, and conditional asset loading keep Core Web Vitals green.', 'cyber-theme'); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"padding":{"top":"1.75rem","right":"1.5rem","bottom":"1.75rem","left":"1.5rem"}},"border":{"width":"1px","radius":"14px"}},"borderColor":"border","backgroundColor":"surface-muted"} -->
		<div class="wp-block-column has-border-color has-border-border-color has-surface-muted-background-color has-background" style="border-width:1px;border-radius:14px;padding-top:1.75rem;padding-right:1.5rem;padding-bottom:1.75rem;padding-left:1.5rem">
			<!-- wp:heading {"level":3,"fontSize":"lg"} -->
			<h3 class="wp-block-heading has-lg-font-size"><?php esc_html_e('Cyber Builder Native', 'cyber-theme'); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"sm"} -->
			<p class="has-ink-muted-color has-text-color has-sm-font-size"><?php esc_html_e('Headers, footers, global colors, and full-width canvases bridge automatically with Cyber Builder.', 'cyber-theme'); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"padding":{"top":"1.75rem","right":"1.5rem","bottom":"1.75rem","left":"1.5rem"}},"border":{"width":"1px","radius":"14px"}},"borderColor":"border","backgroundColor":"surface-muted"} -->
		<div class="wp-block-column has-border-color has-border-border-color has-surface-muted-background-color has-background" style="border-width:1px;border-radius:14px;padding-top:1.75rem;padding-right:1.5rem;padding-bottom:1.75rem;padding-left:1.5rem">
			<!-- wp:heading {"level":3,"fontSize":"lg"} -->
			<h3 class="wp-block-heading has-lg-font-size"><?php esc_html_e('Light & Midnight Styles', 'cyber-theme'); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"sm"} -->
			<p class="has-ink-muted-color has-text-color has-sm-font-size"><?php esc_html_e('Switch between Cyber Light, Cyber Midnight dark mode, and Emerald Editorial with one click in Site Editor.', 'cyber-theme'); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
