<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<span class="meta-date"><a href="<?php echo esc_url(get_the_permalink()); ?>"><?php echo get_the_date('d / M / Y'); ?></a></span>