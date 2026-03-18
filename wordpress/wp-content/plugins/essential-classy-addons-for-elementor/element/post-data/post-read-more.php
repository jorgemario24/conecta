<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<a href="<?php echo esc_url(get_the_permalink()); ?>" class="eca-post-read-more <?php echo esc_attr($buttonHoverEffectH); ?>"><?php echo esc_html($readButtonText); ?></a>
