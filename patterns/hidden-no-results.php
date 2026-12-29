<?php
/**
 * Title: No Results
 * Slug: cyber-theme/hidden-no-results
 * Inserter: no
 *
 * @package CyberTheme
 */

declare(strict_types=1);
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem","left":"1.5rem","right":"1.5rem"}},"border":{"width":"1px","radius":"14px"}},"borderColor":"border","backgroundColor":"surface-muted","layout":{"type":"constrained","contentSize":"520px"}} -->
<div class="wp-block-group has-border-color has-border-border-color has-surface-muted-background-color has-background" style="border-width:1px;border-radius:14px;padding-top:2.5rem;padding-right:1.5rem;padding-bottom:2.5rem;padding-left:1.5rem">
	<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"xl"} -->
	<h3 class="wp-block-heading has-text-align-center has-xl-font-size"><?php esc_html_e('No content found', 'cyber-theme'); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"ink-muted","fontSize":"sm"} -->
	<p class="has-text-align-center has-ink-muted-color has-text-color has-sm-font-size"><?php esc_html_e('Try adjusting your search keywords or browse our latest content.', 'cyber-theme'); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
