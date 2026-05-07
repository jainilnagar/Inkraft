<?php
/**
 * Title: Sidebar
 * Slug: inkraft/sidebar
 * Categories: inkraft
 * Description: Search, recent posts, categories, and tag cloud sidebar.
 *
 * @package Inkraft
 */

?>
<!-- wp:group {"tagName":"aside","className":"inkraft-sidebar is-style-inkraft-card","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<aside class="wp-block-group inkraft-sidebar is-style-inkraft-card has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search the posts…","buttonText":"Search","buttonUseIcon":true} /-->

	<!-- wp:group {"className":"inkraft-sidebar-widget","layout":{"type":"constrained"}} -->
	<div class="wp-block-group inkraft-sidebar-widget">
		<!-- wp:heading {"level":2,"fontSize":"medium"} -->
		<h2 class="wp-block-heading has-medium-font-size">
			<?php echo esc_html_x( 'Recent posts', 'sidebar heading', 'inkraft' ); ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true} /-->
	</div>
	<!-- /wp:group -->
	
	<!-- wp:group {"className":"inkraft-sidebar-widget","layout":{"type":"constrained"}} -->
	<div class="wp-block-group inkraft-sidebar-widget">
		<!-- wp:heading {"level":2,"fontSize":"medium"} -->
		<h2 class="wp-block-heading has-medium-font-size">
			<?php echo esc_html_x( 'Categories', 'sidebar heading', 'inkraft' ); ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:categories {"showPostCounts":true,"showOnlyTopLevel":true} /-->
	</div>
	<!-- /wp:group -->
	
	<!-- wp:group {"className":"inkraft-sidebar-widget","layout":{"type":"constrained"}} -->
	<div class="wp-block-group inkraft-sidebar-widget">
		<!-- wp:heading {"level":2,"fontSize":"medium"} -->
		<h2 class="wp-block-heading has-medium-font-size">
			<?php echo esc_html_x( 'Tags', 'sidebar heading', 'inkraft' ); ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:tag-cloud {"showTagCounts":true} /-->
	</div>
	<!-- /wp:group -->
</aside>
<!-- /wp:group -->