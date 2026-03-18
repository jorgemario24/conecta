<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
$featured_image_url = wp_get_attachment_url( get_post_thumbnail_id( get_the_ID() ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="post-list-content">
		<?php if(!empty($featured_image_url) && !empty($showImage) && $showImage=='yes'){ ?>
			<div class="post-content-image">
				<?php include ECAFE_PATH. 'element/post-data/format-image.php'; ?>
				<div class="post-img-overlay">
					<div class="post-img-inner">
						<?php 
						if(!empty($showTitle) && $showTitle=='yes'){
							include ECAFE_PATH. 'element/post-data/post-meta-title.php';
						}
						if(!empty($showPostMeta) && $showPostMeta=='yes'){
							include ECAFE_PATH. 'element/post-data/post-category-style-1.php';
						} ?>
					</div>
				</div>
			</div>
		<?php } ?>
	</div>
</article>