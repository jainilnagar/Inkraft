<?php
/**
 * Title: Footer
 * Slug: inkraft/footer
 * Categories: footer, inkraft
 * Block Types: core/template-part/footer
 * Description: Footer with logo, title and social icon links.
 *
 * @package Inkraft
 */

?>
<!-- wp:group {"metadata":{"categories":["footer","inkraft"],"patternName":"inkraft/footer","name":"Footer"},"align":"full","className":"inkraft-site-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}},"border":{"top":{"width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull inkraft-site-footer" style="border-top-width:1px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"metadata":{"name":"Footer Top"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:columns -->
			<div class="wp-block-columns">
				<!-- wp:column {"width":"100%"} -->
				<div class="wp-block-column" style="flex-basis:100%">
					<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left","orientation":"horizontal"}} -->
					<div class="wp-block-group">
						<!-- wp:site-logo {"width":45,"style":{"layout":{"selfStretch":"fit","flexSize":null}}} /-->

						<!-- wp:site-title {"level":2} /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:column -->

				<!-- wp:column -->
				<div class="wp-block-column">
					<!-- wp:spacer {"height":"5px"} -->
					<div style="height:5px" aria-hidden="true" class="wp-block-spacer"></div>
					<!-- /wp:spacer -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->

			<!-- wp:social-links {"iconColor":"base","iconColorValue":"var:preset|color|base","iconBackgroundColor":"primary-hover","iconBackgroundColorValue":"var:preset|color|primary-hover","openInNewTab":true,"align":"right","className":"is-style-default","layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} -->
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

		<!-- wp:group {"metadata":{"name":"Footer Bottom"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"has-medium-font-size"} -->
			<p class="has-medium-font-size"><?php esc_html_e( 'Inkraft WordPress Theme', 'inkraft' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"align":"right","className":"has-medium-font-size"} -->
			<p class="has-text-align-right has-medium-font-size">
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