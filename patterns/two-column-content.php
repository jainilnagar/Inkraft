<?php
/**
 * Title: Two Column Content
 * Slug: inkraft/two-column-content
 * Categories: columns, inkraft
 * Description: A balanced two-column section for essays, services, or about pages.
 *
 * @package Inkraft
 */

?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:heading -->
		<h2 class="wp-block-heading">
			<?php echo esc_html_x( 'A quiet design system', 'pattern heading', 'inkraft' ); ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>
			<?php echo esc_html_x( 'Use this column for context, intro copy, or a short editorial manifesto.', 'pattern text', 'inkraft' ); ?>
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
	
	<!-- wp:column --><div class="wp-block-column">
		<!-- wp:heading -->
		<h2 class="wp-block-heading">
			<?php echo esc_html_x( 'Built for publishing', 'pattern heading', 'inkraft' ); ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>
			<?php echo esc_html_x( 'Use this column to highlight categories, newsletter benefits, or author details.', 'pattern text', 'inkraft' ); ?>
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
