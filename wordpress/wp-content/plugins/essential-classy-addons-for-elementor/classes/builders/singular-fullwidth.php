<?php
/*
* Singular Full Width
*/
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
if(class_exists( '\Elementor\Plugin' )){
    \Elementor\Plugin::$instance->frontend->add_body_class( 'elementor-template-full-width' );
}

get_header();

if(class_exists( '\Elementor\Plugin' )){
    do_action( 'elementor/page_templates/header-footer/before_content' );
}

do_action( 'ecafe_content_render' );


if(class_exists( '\Elementor\Plugin' )){
    do_action( 'elementor/page_templates/header-footer/after_content' );
}

get_footer();
