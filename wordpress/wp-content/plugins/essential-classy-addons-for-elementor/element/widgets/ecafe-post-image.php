<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Post_Image extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-post-image';
	}

    public function get_title() {
        return esc_html__('Post Image', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-post-image-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	
	public function get_keywords() {
		return [ 'post','feature','image','post image','post feature image'];
	}

	public function get_script_depends() {
		return [ 'ecafe-post-image' ];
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
				'label' => esc_html__( 'Post Image', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'imageType',
			[
				'label' => esc_html__( 'Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'image',
				'options' => [
					'image'  => esc_html__( 'Image', 'essential-classy-addons-for-elementor' ),
					'background' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name' => 'imageSize',
				'default' => 'full',				
				'exclude' => [ 'custom' ],
			]
		);
		$this->add_control(
			'imageAlign',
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
				],
				'selectors' => [
					'{{WRAPPER}} .ec-post-image-wrapper' => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'imageType' => 'image',
				],
				'label_block' => false,				
			]
		);
		$this->add_control(
			'imageLink',[
				'label'   => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),
				'type'    =>  Controls_Manager::SWITCHER,
				'default' => 'no',
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'condition' => [
					'imageType' => 'image',
				],				
			]
		);
		$this->add_control(
			'imageBgOn',
			[
				'label' => esc_html__( 'Background On', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'section',
				'options' => [
					'section'  => esc_html__( 'Section', 'essential-classy-addons-for-elementor' ),
					'innersection' => esc_html__( 'Inner Section', 'essential-classy-addons-for-elementor' ),
					'column' => esc_html__( 'Column', 'essential-classy-addons-for-elementor' ),
					'container' => esc_html__( 'Container', 'essential-classy-addons-for-elementor' ),
				],
				'condition' => [
					'imageType' => 'background',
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
				'raw' => '<a href="https://ecaddons.com/docs/post-image-blog-builder-tutorial/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		/*image start*/
		$this->start_controls_section(
            'imageStyling',
            [
                'label' => esc_html__('Image', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'imageType' => 'image',
				],
            ]
        );
		$this->add_responsive_control(
			'imageSize',		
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
				  '{{WRAPPER}} .ec-post-image-wrapper img' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]		
		);
		$this->add_responsive_control(
			'imagePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-image-wrapper img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'imageMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-image-wrapper img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->start_controls_tabs( 'tabsImageStyle' );
		$this->start_controls_tab(
			'tabImageN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'imageBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-image-wrapper img',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'imageBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-image-wrapper img',
			]
		);
		$this->add_responsive_control(
			'imageBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-image-wrapper img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'imageShadow',
				'selector' => '{{WRAPPER}} .ec-post-image-wrapper img',
			]
		);
		$this->add_control(
			'imageTransition',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-post-image-wrapper img' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'imageTransform',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-post-image-wrapper img' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabImageHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'imageBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-image-wrapper img:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'imageBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-image-wrapper img:hover',
			]
		);
		$this->add_responsive_control(
			'imageBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-image-wrapper img:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'imageShadowH',
				'selector' => '{{WRAPPER}} .ec-post-image-wrapper img:hover',
			]
		);
		$this->add_control(
			'imageTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-post-image-wrapper img:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'imageTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-post-image-wrapper img:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*image start*/

		/*background start*/
		$this->start_controls_section(
            'backgroundStyling',
            [
                'label' => esc_html__('Background', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'imageType' => 'background',
				],
            ]
        );
		$this->add_responsive_control(
			'imageBgSize',
			[
				'label' => esc_html__( 'Background Size', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'cover',
				'options' => [
					'auto' => esc_html__( 'Auto', 'essential-classy-addons-for-elementor' ),
					'cover' => esc_html__( 'Cover', 'essential-classy-addons-for-elementor' ),
					'contain' => esc_html__( 'Contain', 'essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'#ecpi{{ID}}.ec-post-image-wrapper.ec-post-background' => 'background-size: {{VALUE}}  !important;',
				],
			]
		);
		$this->add_responsive_control(
			'imageBgRepeat',
			[
				'label' => esc_html__( 'Background Repeat', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'no-repeat',
				'options' => [
					'no-repeat' => esc_html__( 'No-repeat', 'essential-classy-addons-for-elementor' ),
					'repeat' => esc_html__( 'Repeat', 'essential-classy-addons-for-elementor' ),
					'repeat-x' => esc_html__( 'Repeat-x','essential-classy-addons-for-elementor' ),
					'repeat-y' => esc_html__( 'Repeat-y','essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'#ecpi{{ID}}.ec-post-image-wrapper.ec-post-background' => 'background-repeat: {{VALUE}}  !important;',
				],
			]
		);
		$this->add_responsive_control(
			'imageBgPosition',
			[
				'label' => esc_html__( 'Background Position', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => [
					'center center' => esc_html__( 'Center Center', 'essential-classy-addons-for-elementor' ),
					'center left' => esc_html__( 'Center Left', 'essential-classy-addons-for-elementor' ),
					'center right' => esc_html__( 'Center Right', 'essential-classy-addons-for-elementor' ),
					'top center' => esc_html__( 'Top Center',  'essential-classy-addons-for-elementor' ),
					'top left' => esc_html__( 'Top Left','essential-classy-addons-for-elementor' ),
					'top right' => esc_html__( 'Top Right','essential-classy-addons-for-elementor' ),
					'bottom center' => esc_html__( 'Bottom Center', 'essential-classy-addons-for-elementor' ),
					'bottom left' => esc_html__( 'Bottom Left','essential-classy-addons-for-elementor' ),
					'bottom right' => esc_html__( 'Bottom Right','essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'#ecpi{{ID}}.ec-post-image-wrapper.ec-post-background' => 'background-position: {{VALUE}}  !important;',
				],
			]
		);
		$this->add_responsive_control(
			'imageBgAttachment',
			[
				'label' => esc_html__( 'Background Attachment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'scroll',
				'options' => [
					'' => esc_html__( 'None', 'essential-classy-addons-for-elementor' ),
					'scroll' => esc_html__( 'Scroll', 'essential-classy-addons-for-elementor' ),
					'fixed' => esc_html__( 'Fixed', 'essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'#ecpi{{ID}}.ec-post-image-wrapper.ec-post-background' => 'background-attachment: {{VALUE}}  !important;',
				],
			]
		);
		$this->add_control(
			'imageBgOverlay',[
				'label'   => esc_html__( 'Overlay', 'essential-classy-addons-for-elementor' ),
				'type'    =>  Controls_Manager::SWITCHER,
				'default' => 'no',
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'separator' => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'imageBgOverlayBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '#ecpi{{ID}}.ec-post-image-wrapper.ec-post-background:before',
				'condition' => [
					'imageBgOverlay' => 'yes',
				],
			]
		);
		$this->end_controls_section();
		/*background start*/
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
		$imageType = !empty($settings['imageType']) ? $settings['imageType'] : 'image';
		$imageSize = !empty($settings['imageSize_size']) ? $settings['imageSize_size'] : 'full';
		$postId = get_the_ID();

		$output = $imgSrc = '';
		if(!empty($imageType)){						
			if($imageType == 'image'){
				$imageLink = !empty($settings['imageLink']) ? $settings['imageLink'] : 'no';
				$imgUrl = get_the_post_thumbnail_url($postId,$imageSize);				
							
					if(!empty($imageLink) && $imageLink == 'yes'){
						$output .= '<a class="ec-post-image-wrapper" href="'.esc_url(get_the_permalink()).'">';
					}else{
						$output .= '<div class="ec-post-image-wrapper">';	
					}				
						$output .= '<img src="'.esc_url($imgUrl).'" alt="'.get_the_title().'" class="ec-post-image" />';
					if(!empty($imageLink) && $imageLink == 'yes'){
						$output .= '</a>';
					}else{
						$output .= '</div>';
					}
			}else if($imageType == 'background'){				
				if (has_post_thumbnail($postId)){
					$imgSrc = get_the_post_thumbnail_url($postId,$imageSize);
				}
				$imageBgOn = !empty($settings['imageBgOn']) ? $settings['imageBgOn'] : 'section';
				$wid=$this->get_id();
				$output .= '<div id="ecpi'.esc_attr($wid).'" class="ec-post-image-wrapper ec-post-background" style="background:url('.esc_url($imgSrc).')" data-bgon='.esc_attr($imageBgOn).'></div>';
				if(!empty($settings['imageBgOverlay']) && $settings['imageBgOverlay'] == 'yes'){
					$output .= '<style>#ecpi'.esc_attr($wid).'.ec-post-image-wrapper.ec-post-background:before{content:"";display:block;position:absolute;top:0;left:0;width:100%;height:100%}</style>';
				}
			}
		}
		echo $output;
	}
}