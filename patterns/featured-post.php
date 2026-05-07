<?php
/**
 * Title: Featured Post Hero
 * Slug: inkraft/featured-post
 * Categories: featured, inkraft
 * Description: Editorial hero section for highlighting a featured article.
 *
 * @package Inkraft
 */

?>
<!-- wp:cover {"dimRatio":0,"overlayColor":"surface","isUserOverlayColor":true,"minHeight":520,"contentPosition":"center center","align":"wide","style":{"border":{"radius":"var(--wp--custom--radius--large)"},"spacing":{"padding":{"top":"var:preset|spacing|70","right":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-cover alignwide" style="border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--70);min-height:520px">
	<span aria-hidden="true" class="wp-block-cover__background has-surface-background-color has-background-dim-0 has-background-dim"></span>
	<div class="wp-block-cover__inner-container">
		<!-- wp:paragraph {"className":"inkraft-hero-kicker","fontSize":"small","textColor":"secondary"} -->
		<p class="inkraft-hero-kicker has-secondary-color has-text-color has-small-font-size">
			<?php echo esc_html_x( 'Featured post', 'pattern kicker', 'inkraft' ); ?>
		</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">
			<?php echo esc_html_x( 'Write with clarity. Publish with calm confidence.', 'pattern heading', 'inkraft' ); ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"large","textColor":"muted"} -->
		<p class="has-muted-color has-text-color has-large-font-size">
			<?php echo esc_html_x( 'Replace this section with a featured post, newsletter intro, or a strong editorial statement.', 'pattern text', 'inkraft' ); ?>
		</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button">
				<a class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'Start reading', 'button text', 'inkraft' ); ?></a>
			</div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
</div>
<!-- /wp:cover -->
