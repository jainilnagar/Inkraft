<?php
/**
 * Title: Post Meta
 * Slug: inkraft/post-meta
 * Categories: inkraft
 * Description: Compact post author, date, and category metadata.
 *
 * @package Inkraft
 */

?>
<!-- wp:group {"className":"inkraft-post-meta","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"wrap"},"fontSize":"small","textColor":"muted"} -->
<div class="wp-block-group inkraft-post-meta has-muted-color has-text-color has-small-font-size">
	<!-- wp:post-author-name {"isLink":true} /-->

	<!-- wp:paragraph -->
	<p><?php echo esc_html_x( '·', 'Separator between author name and date.', 'inkraft' ); ?></p>
	<!-- /wp:paragraph -->
	
	<!-- wp:post-date {"isLink":true} /-->

	<!-- wp:paragraph -->
	<p><?php echo esc_html_x( '·', 'Separator between darw and categories.', 'inkraft' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:post-terms {"term":"category"} /-->
</div>
<!-- /wp:group -->
