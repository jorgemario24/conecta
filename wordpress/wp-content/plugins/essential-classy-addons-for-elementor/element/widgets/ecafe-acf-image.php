<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Acf_Image extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-acf-image';
	}

    public function get_title() {
        return esc_html__('ACF : Image', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-acf-icon';
    }

    public function get_categories() {
        return array('ecacf');
    }
	
	public function get_keywords() {
		return [ 'acf','acf image','image' ];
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
				'label' => esc_html__( 'ACF : Image', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'acfImageType',
			[
				'label' => esc_html__( 'Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'id',
				'options' => [
					'id'  => esc_html__( 'ID', 'essential-classy-addons-for-elementor' ),
					'url' => esc_html__( 'URL', 'essential-classy-addons-for-elementor' ),
					'array' => esc_html__( 'Array', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_control(
			'acfImage',
			[
				'label' => esc_html__( 'Select Field', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'label_block' => true,
				'multiple' => false,
				'groups' => \EcafeHelper::ecGetAcfFields('image'),
			]
		);
		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name' => 'acfImageSize',
				'default' => 'full',				
				'exclude' => [ 'custom' ],
				'condition' => [
					'acfImageType' => 'id'
				]
			]
		);
		$this->add_control(
			'ecPrefixText',
			[
				'label' => esc_html__( 'Prefix', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'placeholder' => esc_html__( 'Enter Prefix Text', 'essential-classy-addons-for-elementor' ),
				'separator' => 'before',
			]
		);
		$this->add_control(
			'ecPostfixText',
			[
				'label' => esc_html__( 'Postfix', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'placeholder' => esc_html__( 'Enter Postfix Text', 'essential-classy-addons-for-elementor' ),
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
				'raw' => '<a href="https://ecaddons.com/elements/advanced-custom-fields-acf/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		$this->start_controls_section(
            'acfImageStyling',
            [
                'label' => esc_html__('Acf Image', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'acfImageAlign',
			[
				'label' => esc_html__( 'Alignment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-center',
					],
					'flex-end' => [
						'title' => esc_html__( 'Right', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-right',
					],
					'space-between' => [
						'title' => esc_html__( 'Space Between', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-stretch',
					],
				],
				'selectors' => [
                    '{{WRAPPER}} .eca-acf-image' => 'justify-content:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
  			'acfImageSize',		
  			[		
  				'label' => esc_html__( 'Size', 'essential-classy-addons-for-elementor' ),		
  				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px','%'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 1000,
					],
					'%' => [		
						'min' => 1,		
						'max' => 100,
						'step' => 1,
					],
				],
				'selectors' => [		
					'{{WRAPPER}} .eca-acf-image img' => 'width:{{SIZE}}{{UNIT}};',
				],		
  			]		
  		);
		$this->add_responsive_control(
			'acfImagePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-acf-image img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->start_controls_tabs( 'tabsacfImageStyle' );
		$this->start_controls_tab(
			'tabacfImageNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'acfImageBgNorm',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-acf-image img',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'acfImageBorderNorm',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-acf-image img',
			]
		);
		$this->add_responsive_control(
			'acfImageBrNorm',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eca-acf-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'acfImageShadowNorm',
				'selector' => '{{WRAPPER}} .eca-acf-image img',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabacfImageHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'acfImageBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-acf-image img:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'acfImageBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-acf-image img:hover',
			]
		);
		$this->add_responsive_control(
			'acfImageBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eca-acf-image img:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'acfImageShadowH',
				'selector' => '{{WRAPPER}} .eca-acf-image img:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
            'acfPrefixStyling',
            [
                'label' => esc_html__('Prefix', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'acfPrefixMinWidth',		
			[		
				'label' => esc_html__( 'Min. Width', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px','%'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 500,
					],
					'%' => [		
						'min' => 1,		
						'max' => 100,
						'step' => 1,
					],
				],
				'selectors' => [		
					'{{WRAPPER}} .eca-acf-prefix' => 'min-width:{{SIZE}}{{UNIT}};',
				],		
			]
		);
		$this->add_responsive_control(
			'acfPrefixMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-acf-prefix' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'acfPrefixTypo',
				'selector' => '{{WRAPPER}} .eca-acf-prefix',				
			]
		);
		$this->add_control(
			'acfPrefixColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eca-acf-prefix' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'acfPostfixStyling',
            [
                'label' => esc_html__('Postfix', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'acfPostfixMinWidth',		
			[		
				'label' => esc_html__( 'Min. Width', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px','%'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 500,
					],
					'%' => [		
						'min' => 1,		
						'max' => 100,
						'step' => 1,
					],
				],
				'selectors' => [		
					'{{WRAPPER}} .eca-acf-postfix' => 'min-width:{{SIZE}}{{UNIT}};',
				],		
			]
		);
		$this->add_responsive_control(
			'acfPostfixMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-acf-postfix' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'acfPostfixTypo',
				'selector' => '{{WRAPPER}} .eca-acf-postfix',				
			]
		);
		$this->add_control(
			'acfPostfixColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eca-acf-postfix' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
		if( class_exists('ACF') ) {
			$acfImageType = !empty($settings['acfImageType']) ? $settings['acfImageType'] : 'id';
			$acfImage = !empty($settings['acfImage']) ? $settings['acfImage'] : '';
			if(!empty($acfImage)){
				$image = get_field($acfImage);
				$ecPrefixText = !empty($settings['ecPrefixText']) ? $settings['ecPrefixText'] : '';
				$ecPostfixText = !empty($settings['ecPostfixText']) ? $settings['ecPostfixText'] : '';
				
				if(!empty($image)) {
					echo '<div class="eca-acf-image">';
						if(!empty($ecPrefixText)){
							echo '<div class="eca-acf-prefix">'.esc_html($ecPrefixText).'</div>';
						}
						if(!empty($acfImageType) && $acfImageType == 'id'){					
							$size = !empty($settings['acfImageSize_size']) ? $settings['acfImageSize_size'] : 'full';					
							echo wp_get_attachment_image( $image, $size );
						}else if(!empty($acfImageType) && $acfImageType == 'url'){
							echo '<img src="'.esc_url($image).'" />';
						}else if(!empty($acfImageType) && $acfImageType == 'array' && !empty($image['url']) ){
							echo '<img src="'.esc_url($image['url']).'" alt="'.esc_attr($image['alt']).'" />';
						}
						if(!empty($ecPostfixText)){
							echo '<div class="eca-acf-postfix">'.esc_html($ecPostfixText).'</div>';
						}
					echo '</div>';
				}				
			}
		}
	}
}