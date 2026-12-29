<?php
/**
 * Title: Cyber Hero Banner
 * Slug: cyber-theme/hero-modern
 * Categories: cyber-theme, banner, featured
 * Keywords: hero, banner, landing, cyber
 * Viewport Width: 1280
 *
 * @package CyberTheme
 */

declare(strict_types=1);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"clamp(1.25rem, 4vw, 3rem)","right":"clamp(1.25rem, 4vw, 3rem)"}}},"gradient":"cyber-hero","textColor":"surface","layout":{"type":"constrained","contentSize":"860px"}} -->
<div class="wp-block-group alignfull has-surface-color has-cyber-hero-gradient-background has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:clamp(1.25rem, 4vw, 3rem);padding-bottom:var(--wp--preset--spacing--70);padding-left:clamp(1.25rem, 4vw, 3rem)">
	<!-- wp:paragraph {"align":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"}},"textColor":"accent","fontSize":"xs"} -->
	<p class="has-text-align-center has-accent-color has-text-color has-xs-font-size" style="font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e('Built for Cyber Builder & WordPress FSE', 'cyber-theme'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"style":{"color":{"text":"#ffffff"}},"fontSize":"3xl"} -->
	<h1 class="wp-block-heading has-text-align-center has-text-color has-3xl-font-size" style="color:#ffffff"><?php esc_html_e('Design Fast, Modern Websites Without Limits', 'cyber-theme'); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#cbd5e1"}},"fontSize":"lg"} -->
	<p class="has-text-align-center has-text-color has-lg-font-size" style="color:#cbd5e1"><?php esc_html_e('Cyber Theme pairs cleanly with Cyber Builder to deliver synced design tokens, responsive Flexbox and CSS Grid layouts, and lightweight semantic pages.', 'cyber-theme'); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#features"><?php esc_html_e('Get Started', 'cyber-theme'); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline","style":{"color":{"text":"#ffffff"},"border":{"color":"rgba(255,255,255,0.45)","width":"1px"}}} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-text-color has-border-color wp-element-button" href="#learn-more" style="border-color:rgba(255,255,255,0.45);border-width:1px;color:#ffffff"><?php esc_html_e('Explore Features', 'cyber-theme'); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
