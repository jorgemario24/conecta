<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Core\Schemes\Typography;
use Elementor\Scheme_Color;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Googlemap_Embed extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-googlemap-embed';
	}

    public function get_title() {
        return esc_html__('Google Map Embed', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-googlemap-embed-icon';
    }

    public function get_categories() {
        return array('ecembed');
    }
	
	public function get_keywords() {
		return [ 'googlemap embed', 'google map embed', 'google', 'map', 'embed' ];
	}
	public function get_custom_help_url() {
		return 'https://store.kapasias.com/helpdesk/';
	}
	public function has_widget_inner_wrapper(): bool {
		return false;
	}
    protected function register_controls() {
		
		$this->start_controls_section(
			'contentSection',
			[
				'label' => esc_html__( 'Google Map Embed', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);		
		$this->add_control('location',
			[
				'label'=>__('Location','essential-classy-addons-for-elementor'),
				'type'=>Controls_Manager::TEXT,
				'default'=>__('Brisbane, Australia','essential-classy-addons-for-elementor'),
				'placeholder'=>__('Enter Location','essential-classy-addons-for-elementor'),
			]
		);		
		$this->add_control('gmZoom',
			[
				'label'=>__('Zoom','essential-classy-addons-for-elementor'),
				'type'=>Controls_Manager::SLIDER,
				'size_units'=>['px'],
				'range' => [
					'px'=>[
						'min' => 0,
						'max' => 21,
						'step' => 1,
					],
				],
				'default' => [
					'unit'=>'px',
					'size'=>3,
				],
			]
		);
		$this->add_control('gmWidth',
			[
				'label'=>__('Width','essential-classy-addons-for-elementor'),
				'type'=>Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1500,
						'step' => 5,
					],
				],
				'default' => [
					'unit'=>'px',
					'size'=>600,
				],
				'selectors' => [
					'{{WRAPPER}} .ec-social-embed iframe' => 'width:{{SIZE}}{{UNIT}}',
				],
			]
		);
		$this->add_control('gmHeight',
			[
				'label'=>__('Height','essential-classy-addons-for-elementor'),
				'type'=>Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1500,
						'step' => 5,
					],
				],
				'default' => [
					'unit'=>'px',
					'size'=>450,
				],
				
				'selectors' => [
					'{{WRAPPER}} .ec-social-embed iframe' => 'height:{{SIZE}}{{UNIT}}',
				],
			]
		);
		$this->end_controls_section();
		
		/*help start*/
		$this->start_controls_section(
			'ecHelpsection',
			[
				'label' => esc_html__( 'Help', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'ecHelpHtml',
			[				
				'type' => Controls_Manager::RAW_HTML,
				'raw' => '<a href="https://ecaddons.com/elements/google-map-embed/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		$this->start_controls_section(
            'section_styling',
            [
                'label' => esc_html__('Embed', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,				
            ]
        );
        $this->add_responsive_control(
			'alignment',
			[
				'label' => esc_html__( 'Content Alignment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'default' => 'center',
				'options' => [					
					'left' => [
						'title' => esc_html__( 'Left', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-right',
					],	
				],
				'selectors' => [
					'{{WRAPPER}} .ec-social-embed' => 'text-align: {{VALUE}}',
				],
			]
		);		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gmBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-social-embed',
			]
		);
		$this->end_controls_section();		
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
			$output = '<div class="ec-social-embed">';
				$location = !empty($settings['location']) ? $settings['location'] : 'Brisbane+Australia';
				$zoom = (!empty($settings['gmZoom']) && !empty($settings['gmZoom']['size']) ) ? (int)$settings['gmZoom']['size'] : 1;
				$loading = ' loading="lazy"';
				$frameborder = ' frameborder="0"';
				$scrolling = ' scrolling="no"';
				
				$output .= '<iframe src="https://maps.google.com/maps?q='.esc_attr($location).'&z='.esc_attr($zoom).'&output=embed"  '.esc_attr($loading).' allowfullscreen '.esc_attr($frameborder).' '.esc_attr($scrolling).'></iframe>';
			$output .= '</div>';					
		echo $output;
	}
}