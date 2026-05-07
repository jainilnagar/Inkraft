<?php
/**
 * Title: Centered footer
 * Slug: inkraft/footer-centered
 * Categories: footer, inkraft
 * Block Types: core/template-part/footer
 * Description: Footer with centered logo, site title and social icons.
 *
 * @package Inkraft
 */

?>
<!-- wp:group {"metadata":{"categories":["footer","inkraft"],"patternName":"inkraft/footer-centered","name":"Centered Footer"},"align":"full","className":"inkraft-site-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}},"border":{"top":{"width":"1px"}}},"layout":{"type":"constrained","justifyContent":"center"}} -->
<div class="wp-block-group alignfull inkraft-site-footer" style="border-top-width:1px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"metadata":{"name":"Footer Top"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","orientation":"horizontal"}} -->
			<div class="wp-block-group">
				<!-- wp:site-logo {"width":45,"style":{"layout":{"selfStretch":"fit","flexSize":null}}} /-->

				<!-- wp:site-title {"level":2} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:spacer {"height":"10px"} -->
			<div style="height:10px" aria-hidden="true" class="wp-block-spacer"></div>
			<!-- /wp:spacer -->

			<!-- wp:social-links {"iconColor":"base","iconColorValue":"var:preset|color|base","iconBackgroundColor":"primary-hover","iconBackgroundColorValue":"var:preset|color|primary-hover","openInNewTab":true,"align":"right","className":"is-style-default","layout":{"type":"flex","justifyContent":"center","orientation":"horizontal","flexWrap":"wrap"}} -->
			<ul class="wp-block-social-links alignright has-icon-color has-icon-background-color is-style-default">
				<!-- wp:social-link {"url":"#","service":"facebook"} /-->
				<!-- wp:social-link {"url":"#","service":"x"} /-->
				<!-- wp:social-link {"url":"#","service":"youtube"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:group -->

		<!-- wp:spacer {"height":"20px"} -->
		<div style="height:20px" aria-hidden="true" class="wp-block-spacer"></div>
		<!-- /wp:spacer -->

		<!-- wp:group {"metadata":{"name":"Footer Bottom"},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"align":"center","className":"has-medium-font-size"} -->
			<p class="has-text-align-center has-medium-font-size"><?php esc_html_e( 'Inkraft WordPress Theme', 'inkraft' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"align":"center","className":"has-medium-font-size"} -->
			<p class="has-text-align-center has-medium-font-size">
				<?php
				printf(
					/* translators: Proudly powered by WordPress. %s: WordPress link. */
					esc_html__( 'Proudly powered by %s', 'inkraft' ),
					'<a href="' . esc_url( __( 'https://wordpress.org', 'inkraft' ) ) . '" rel="nofollow">WordPress</a>'
				);
				?>
			</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
