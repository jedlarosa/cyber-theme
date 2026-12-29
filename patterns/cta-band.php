<?php
/**
 * Title: Call to Action Banner
 * Slug: cyber-theme/cta-band
 * Categories: cyber-theme, call-to-action
 * Keywords: cta, conversion, banner
 * Viewport Width: 1200
 *
 * @package CyberTheme
 */

declare(strict_types=1);
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"18px"}},"gradient":"cyber-brand","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide has-cyber-brand-gradient-background has-background" style="border-radius:18px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"constrained","contentSize":"620px"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2,"style":{"color":{"text":"#ffffff"}},"fontSize":"2xl"} -->
		<h2 class="wp-block-heading has-text-color has-2xl-font-size" style="color:#ffffff"><?php esc_html_e('Ready to launch your next site?', 'cyber-theme'); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"color":{"text":"#e0e7ff"}}} -->
		<p class="has-text-color" style="color:#e0e7ff"><?php esc_html_e('Start designing visually with Cyber Theme and Cyber Builder today.', 'cyber-theme'); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"style":{"color":{"background":"#ffffff","text":"#0f172a"}}} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-text-color has-background wp-element-button" href="#" style="color:#0f172a;background-color:#ffffff"><?php esc_html_e('Start Building →', 'cyber-theme'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
