<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
$featured_image_url = wp_get_attachment_url( get_post_thumbnail_id( get_the_ID() ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="post-list-content">
		<?php ?>
		<div class="post-content-image">
			<a href="<?php echo esc_url(get_the_permalink()); ?>">
				<?php 
				if(!empty($featured_image_url) && !empty($showImage) && $showImage=='yes'){
					include ECAFE_PATH. 'element/post-data/format-image.php'; 
				}
				if(!empty($showTitle) && $showTitle=='yes'){
					include ECAFE_PATH. 'element/post-data/post-meta-title-3.php';
				}
				?>
			</a>
		</div>
	</div>
</article>