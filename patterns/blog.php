<?php
/**
 * Title: Blog
 * Slug: inkraft/blog
 * Categories: posts, inkraft
 * Block Types: core/template-part/blog
 * Description: List of posts with sidebar.
 *
 * @package Inkraft
 */

?>
<!-- wp:group {"metadata":{"categories":["posts","inkraft"],"patternName":"inkraft/blog","name":"Blog"}} -->
<div class="wp-block-group">
	<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","className":"inkraft-post-list"} -->
	<div class="wp-block-query alignwide inkraft-post-list">
		<!-- wp:post-template {"style":{"blockGap":"0px"}} -->
			<!-- wp:group {"tagName":"article","className":"is-style-inkraft-card","backgroundColor":"base-2","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
			<article class="wp-block-group is-style-inkraft-card has-base-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"var(--wp--custom--radius--large)"}}} /-->
				
				<!-- wp:post-title {"isLink":true,"fontSize":"x-large"} /-->

				<!-- wp:pattern {"slug": "inkraft/post-meta"} /-->

				<!-- wp:post-excerpt {"moreText":"Continue reading"} /-->
			</article>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
			<!-- wp:query-pagination-previous /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next /-->
		<!-- /wp:query-pagination -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'Sorry, but nothing was found. Please try a search with different keywords.', 'Message explaining that there are no results returned from a search.', 'inkraft' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->	
</div>
<!-- /wp:group -->
