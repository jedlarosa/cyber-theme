<?php
/**
 * Title: 404 Content
 * Slug: cyber-theme/hidden-404
 * Inserter: no
 *
 * @package CyberTheme
 */

declare(strict_types=1);
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"800","letterSpacing":"0.08em"}},"textColor":"primary","fontSize":"sm"} -->
	<p class="has-text-align-center has-primary-color has-text-color has-sm-font-size" style="font-weight:800;letter-spacing:0.08em">404</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"2xl"} -->
	<h1 class="wp-block-heading has-text-align-center has-2xl-font-size"><?php esc_html_e('Page not found', 'cyber-theme'); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"ink-muted"} -->
	<p class="has-text-align-center has-ink-muted-color has-text-color"><?php esc_html_e('The page you are looking for might have been moved, renamed, or is temporarily unavailable.', 'cyber-theme'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php echo esc_attr__('Search', 'cyber-theme'); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__('Search the site...', 'cyber-theme'); ?>","buttonText":"<?php echo esc_attr__('Search', 'cyber-theme'); ?>","width":100,"widthUnit":"%"} /-->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"0.75rem"}}}} -->
	<div class="wp-block-buttons" style="margin-top:0.75rem">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to Home', 'cyber-theme'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
