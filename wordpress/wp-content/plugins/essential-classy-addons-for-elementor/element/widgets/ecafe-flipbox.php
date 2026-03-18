<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Flipbox extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-flipbox';
	}

    public function get_title() {
        return esc_html__('Flipbox', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-flipbox-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	
	public function get_keywords() {
		return [ 'flipbox','flip box','flip info','info flip','front','front back' ];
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
				'label' => esc_html__( 'Flipbox', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'contentLayout',
			[
				'label' => esc_html__( 'Layout', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'layout1',
				'options' => [
					'layout1'  => esc_html__( 'Layout 1','essential-classy-addons-for-elementor' ),
					'layout2'  => esc_html__( 'Layout 2','essential-classy-addons-for-elementor' ),
					'layout3'  => esc_html__( 'Layout 3','essential-classy-addons-for-elementor' ),
					'layout4'  => esc_html__( 'Layout 4','essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->start_controls_tabs( 'tabsFlipbox' );
		$this->start_controls_tab(
			'tabFlipboxFront',
			[
				'label' => esc_html__( 'Front', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'iconImage',
			[
				'label' => esc_html__( 'Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'icon',
				'options' => [
					'icon'  => esc_html__( 'Icon', 'essential-classy-addons-for-elementor' ),
					'image'  => esc_html__( 'Image','essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_control(
			'iconLibrary',
			[
				'label' => esc_html__( 'Icon', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-star',
					'library' => 'solid',
				],
				'condition' => [
					'iconImage' => 'icon'
				],
			]
		);
		$this->add_control(
			'imageSelect',
			[
				'label' => esc_html__( 'Image', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'media_type' => 'image',
				'dynamic' => [
					'active'   => true,
				],
				'condition' => [
					'iconImage' => 'image'
				],
			]
		);
		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name' => 'imageSelectThumbnail',
				'default' => 'full',
				'exclude' => [ 'custom' ],
				'condition' => [
					'iconImage' => 'image'
				],
			]
		);
		$this->add_control(
			'flipboxTitle',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),				
				'separator' => 'before',
			]
		);
		$this->add_control(
			'flipboxTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'flipboxSubTitle',
			[
				'label' => esc_html__( 'Sub Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Sub Title', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),				
				'separator' => 'before',
			]
		);
		$this->add_control(
			'flipboxSubTitleTag',
			[
				'label' => esc_html__( 'Sub Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabFlipboxBack',
			[
				'label' => esc_html__( 'Back', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'flipboxDesc',
			[
				'label' => esc_html__( 'Description', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter your Description', 'essential-classy-addons-for-elementor' ),
				'dynamic' => ['active' => true,],
				'separator' => 'before',
			]
		);
		$this->add_control(
			'buttonText',
			[
				'label' => esc_html__( 'Button Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Click Here', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),				
				'separator' => 'before',
			]
		);
		$this->add_control(
			'buttonLink',
			[
				'label' => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::URL,
				'dynamic' => ['active' => true,],				
				'placeholder' => esc_html__( '#', 'essential-classy-addons-for-elementor' ),
				'default' => [
					'url' => '#',
				],
			]
		);
		$this->add_control(
			'buttonLinkBox',
			[
				'label'     => esc_html__( 'Box Link', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'transitionSpeed',		
			[		
				'label' => esc_html__( 'Transition Speed(ms)', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 100,		
						'max' => 2000,
					],		
				],
				'default' => [
					'unit' => 'px',
					'size' => 500,
				],
				'selectors' => [		
					'{{WRAPPER}}  .ec-flipbox-wrapper .ec-flipbox-wrap' => 'transition :all {{SIZE}}ms ease;',
				],		
			]		
		);
		$this->add_responsive_control(
			'boxPadding',
			[
				'label' => esc_html__( 'Box Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'fbminheight',		
			[		
				'label' => esc_html__( 'Min. Height', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 1000,
					],		
				],
				'default' => [
					'unit' => 'px',
					'size' => 300,
				],
				'selectors' => [		
					'{{WRAPPER}} .ec-flipbox-wrapper,
					{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-wrap,
					{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front,
					{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back' => 'min-height :{{SIZE}}px;',
				],		
			]		
		);
		$this->add_control(
			'contentAnimation',
			[
				'label'   => esc_html__( 'Content Animation', 'essential-classy-addons-for-elementor' ),
				'type'    =>  Controls_Manager::SWITCHER,
				'default' => 'no',
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),	
			]
		);
		$this->end_controls_section();
		
		/*Tippy Tooltip Options*/
		include ECAFE_PATH. "element/widgets/ecafe-tippy-options.php";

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
				'raw' => '<a href="https://ecaddons.com/elements/flipbox/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		/*icon start*/
		$this->start_controls_section(
            'iconStyling',
            [
                'label' => esc_html__('Icon', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'iconImage' => 'icon',
				],
            ]
        );
		$this->add_responsive_control(
			'iconPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'iconMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'iconSize',		
			[		
				'label' => esc_html__( 'Icon Size', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 200,
					],		
				],
				'default' => [
					'unit' => 'px',
					'size' => 20,
				],
				'selectors' => [		
					'{{WRAPPER}}  .eca-icon-image.eca-icon i:before' => 'font-size :{{SIZE}}px;',
					'{{WRAPPER}}  .eca-icon-image.eca-icon svg' => 'width:{{SIZE}}px;height:{{SIZE}}px;',
				],		
			]		
		);
		$this->add_control(
			'iconColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}}  .eca-icon-image.eca-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'iconBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-icon-image.eca-icon',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'iconBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-icon-image.eca-icon',
			]
		);
		$this->add_responsive_control(
			'iconBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eca-icon-image.eca-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'iconShadowN',
				'selector' => '{{WRAPPER}} .eca-icon-image.eca-icon',
			]
		);
		$this->add_control(
			'iconTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-icon' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'iconTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-icon' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_section();
		/*icon end*/

		/*Image start*/
		$this->start_controls_section(
            'imageStyling',
            [
                'label' => esc_html__('Image', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'iconImage' => 'image',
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
					'{{WRAPPER}} .eca-icon-image.eca-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .eca-icon-image.eca-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
  			'imageMaxWidth',		
  			[		
  				'label' => esc_html__( 'Max Width', 'essential-classy-addons-for-elementor' ),		
  				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 500,
					],		
				],
				'selectors' => [		
					'{{WRAPPER}} .eca-icon-image.eca-image' => 'max-width:{{SIZE}}{{UNIT}};',
				],		
  			]		
  		);
		  $this->add_responsive_control(
			'imageMaxHeight',		
			[		
				'label' => esc_html__( 'Max Height', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 500,
					],		
				],
				'selectors' => [		
					'{{WRAPPER}} .eca-icon-image.eca-image' => 'max-height:{{SIZE}}{{UNIT}};',
				],		
			]		
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'imageBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-icon-image.eca-image',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'imageBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-icon-image.eca-image',
			]
		);
		$this->add_responsive_control(
			'imageBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eca-icon-image.eca-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'imageShadowN',
				'selector' => '{{WRAPPER}} .eca-icon-image.eca-image',
			]
		);
		$this->add_control(
			'imageTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-image' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'imageTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-image' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'mask_shape_image',
			[
				'label' => esc_html__( 'Mask Image', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .eca-image' => 'mask-image: url({{URL}});-webkit-mask-image: url({{URL}});-webkit-mask-size: 100% 100%;-webkit-mask-repeat: no-repeat;',
				],
			]
		);
		$this->end_controls_section();
		/*image end*/

		/*title start*/
		$this->start_controls_section(
            'titleStyling',
            [
                'label' => esc_html__('Title', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'titlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'titleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'titleTypo',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title',				
			]
		);
		$this->add_control(
			'titleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title',
			]
		);
		$this->add_responsive_control(
			'titleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowN',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title',
			]
		);
		$this->add_control(
			'titleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'titleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_section();
		/*title end*/

		/*subtitle start*/
		$this->start_controls_section(
            'subtitleStyling',
            [
                'label' => esc_html__('Sub Title', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'subtitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'subtitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitleTypo',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title',				
			]
		);
		$this->add_control(
			'subtitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'subtitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'subtitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title',
			]
		);
		$this->add_responsive_control(
			'subtitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'subtitleShadowN',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'subtitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title',
			]
		);
		$this->add_control(
			'subtitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'subtitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front .eca-flipbox-sub-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_section();
		/*subtitle end*/

		/*back title start*/
		$this->start_controls_section(
            'backtitleStyling',
            [
                'label' => esc_html__('Back Title', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'btitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'btitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'btitleTypo',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title',				
			]
		);
		$this->start_controls_tabs( 'tabsBTitletyle' );
		$this->start_controls_tab(
			'tabBTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'btitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'btitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'btitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title',
			]
		);
		$this->add_responsive_control(
			'btitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btitleShadowN',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'btitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title',
			]
		);
		$this->add_control(
			'btitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'btitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabBTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'btitleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'btitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'btitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover',
			]
		);
		$this->add_responsive_control(
			'btitleBrHover',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btitleShadowH',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'btitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover',
			]
		);
		$this->add_control(
			'btitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'btitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-title:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();		
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*back title end*/

		/*back desc start*/
		$this->start_controls_section(
            'descStyling',
            [
                'label' => esc_html__('Description', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'descPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc,
					{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'descMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc,
					{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'descTypo',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc,
				{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc p',				
			]
		);
		$this->add_responsive_control(
			'descAlign',
			[
				'label' => esc_html__( 'Text Alignment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::CHOOSE,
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
					'justify' => [
						'title' => esc_html__( 'Justify', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-stretch',
					],
				],
				'selectors' => [
                    '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc,
					{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc p' => 'text-align:{{VALUE}};',
                ],
			]
		);
		$this->start_controls_tabs( 'tabsDescStyle' );
		$this->start_controls_tab(
			'tabDescNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'descColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc,
					{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'descBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'descBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc',
			]
		);
		$this->add_responsive_control(
			'descBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'descShadowN',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'descTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc',
			]
		);
		$this->add_control(
			'descTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'descTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();		
		$this->start_controls_tab(
			'tabDescHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'descColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover,{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'descBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'descBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover',
			]
		);
		$this->add_responsive_control(
			'descBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'descShadowH',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'descTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover',
			]
		);
		$this->add_control(
			'descTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'descTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back .eca-flipbox-desc:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*back desc end*/

		/*button start*/
		$this->start_controls_section(
            'buttonStyling',
            [
                'label' => esc_html__('Button', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'buttonPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'buttonMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'buttonTypography',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button',				
			]
		);
		$this->start_controls_tabs( 'tabsButtontyle' );
		$this->start_controls_tab(
			'tabButtonN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'buttonColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'buttonBackgroundN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button',
				'condition' => [
					'buttonHoverEffectH!' => 'yes',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'buttonBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button',
			]
		);
		$this->add_responsive_control(
			'buttonBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'buttonShadowN',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button',
			]
		);
		$this->add_control(
			'buttonTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'buttonTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);		
		$this->end_controls_tab();		
		$this->start_controls_tab(
			'tabButtonH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'buttonHoverEffectH',
			[
				'label'     => esc_html__( 'Hover Effect', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->add_control(
			'buttonEffectPosH',
			[
				'label' => esc_html__( 'Position', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => '',
				'options' => [
					'' => esc_html__( 'Bottom', 'essential-classy-addons-for-elementor' ),
					'eca-button-hover-effect-top' => esc_html__( 'Top', 'essential-classy-addons-for-elementor' ),
					'eca-button-hover-effect-left' => esc_html__( 'Left', 'essential-classy-addons-for-elementor' ),
					'eca-button-hover-effect-right' => esc_html__( 'Right', 'essential-classy-addons-for-elementor' ),
				],
				'condition' => [
					'buttonHoverEffectH' => 'yes',
				]
			]
		);
		$this->add_control(
			'buttonColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'buttonBackgroundH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button:hover',
				'condition' => [
					'buttonHoverEffectH!' => 'yes',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bBgEffectHover',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-button-hover-effect:hover:after',
				'condition' => [
					'buttonHoverEffectH' => 'yes',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'buttonBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button:hover',
			]
		);
		$this->add_responsive_control(
			'buttonBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'buttonShadowH',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button:hover',
			]
		);
		$this->add_control(
			'buttonTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'buttonTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .eca-flipbox-button:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);		
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*button end*/

		/*front start*/
		$this->start_controls_section(
            'frontStyling',
            [
                'label' => esc_html__('Front', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'frontPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'frontBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'frontBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front',
			]
		);
		$this->add_responsive_control(
			'frontBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'frontShadowN',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-front',
			]
		);
		$this->end_controls_section();
		/*front end*/

		/*back start*/
		$this->start_controls_section(
            'backStyling',
            [
                'label' => esc_html__('Back', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'backPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'backBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'backBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back',
			]
		);
		$this->add_responsive_control(
			'backBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'backShadowN',
				'selector' => '{{WRAPPER}} .ec-flipbox-wrapper .ec-flipbox-back',
			]
		);
		$this->end_controls_section();
		/*back end*/
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
		$contentLayout=!empty($settings["contentLayout"]) ? $settings["contentLayout"] : 'layout1';
		$iconImage=!empty($settings["iconImage"]) ? $settings["iconImage"] : 'icon';
		$iconLibrary=!empty($settings["iconLibrary"]) ? $settings["iconLibrary"] : '';
		$imageSelect=!empty($settings["imageSelect"]) ? $settings["imageSelect"] : '';
		$contentAnimation= isset($settings["contentAnimation"]) ? $settings["contentAnimation"] : 'no';

		$iconImageOP = $title = $subtitle = $desc = $button = '';
		if(!empty($iconImage)){
			if($iconImage=='icon'){
				if(!empty($iconLibrary)){
					ob_start();
					\Elementor\Icons_Manager::render_icon( $iconLibrary, [ 'aria-hidden' => 'true' ]);
					$iconImageOP = '<span class="eca-icon-image eca-icon">'.ob_get_contents().'</span>';
					ob_end_clean();
				}
			}else if($iconImage=='image'){
				if(!empty($settings["imageSelect"]["url"])){
					$imageSelect=$settings['imageSelect']['id'];
					$img = wp_get_attachment_image_src($imageSelect,$settings['imageSelectThumbnail_size']);
					$imgSrc = $img[0];
					$imageId=$settings["imageSelect"]["id"];
					$imageAlt = get_post_meta($imageId, '_wp_attachment_image_alt', TRUE);
					if(!empty($imageAlt)){
						$imageAlt = get_the_title($imageId);
					}else {
						$imageAlt = 'Image';
					}
					$iconImageOP = '<img class="eca-icon-image eca-image" src='.esc_url($imgSrc).' alt="'.esc_attr($imageAlt).'" />';
				}
			}
		}

		$flipboxTitle=!empty($settings["flipboxTitle"]) ? $settings["flipboxTitle"] : '';
		$flipboxTitleTag=!empty($settings["flipboxTitleTag"]) ? $settings["flipboxTitleTag"] : 'h1';
		if(!empty($flipboxTitle)){
			$title = '<'.\EcafeHelper::check_and_validate_html_tag($flipboxTitleTag).' class="eca-flipbox-title">'.esc_html($flipboxTitle).'</'.\EcafeHelper::check_and_validate_html_tag($flipboxTitleTag).'>';
		}

		$flipboxSubTitle=!empty($settings["flipboxSubTitle"]) ? $settings["flipboxSubTitle"] : '';
		$flipboxSubTitleTag=!empty($settings["flipboxSubTitleTag"]) ? $settings["flipboxSubTitleTag"] : 'h2';
		if(!empty($flipboxSubTitle)){
			$subtitle = '<'.\EcafeHelper::check_and_validate_html_tag($flipboxSubTitleTag).' class="eca-flipbox-sub-title">'.esc_html($flipboxSubTitle).'</'.\EcafeHelper::check_and_validate_html_tag($flipboxSubTitleTag).'>';
		}
		
		$flipboxDesc=!empty($settings["flipboxDesc"]) ? $settings["flipboxDesc"] : '';
		if(!empty($flipboxDesc)){
			$desc = '<div class="eca-flipbox-desc">'.wp_kses_post($flipboxDesc).'</div>';
		}

		$buttonText=!empty($settings["buttonText"]) ? $settings["buttonText"] : '';
		$buttonLink=!empty($settings["buttonLink"]["url"]) ? esc_url($settings["buttonLink"]["url"]) : '';
		$buttonLinkBox = isset($settings['buttonLinkBox']) ? $settings['buttonLinkBox'] : '';
		$buttonLinkTarget = $buttonLinkNoFollow = ''; 
		if(!empty($buttonLink)){							
			$buttonLinkTarget = $settings['buttonLink']['is_external'] ? ' target="_blank"' : '';
			$buttonLinkNoFollow = $settings['buttonLink']['nofollow'] ? ' rel="nofollow"' : '';
		}

		if(!empty($buttonText)){
			$buttonHoverEffectH = (isset($settings['buttonHoverEffectH']) && $settings['buttonHoverEffectH'] == 'yes') ? 'eca-button-hover-effect '.esc_attr($settings['buttonEffectPosH']) : '';
			if(isset($buttonLinkBox) && $buttonLinkBox=='yes'){
				$button = '<div class="eca-flipbox-button '.esc_attr($buttonHoverEffectH).'">'.esc_html($buttonText).'</div>';
			}else{
				$button = '<a class="eca-flipbox-button '.esc_attr($buttonHoverEffectH).'" href="'.$buttonLink.'"' . $buttonLinkTarget . $buttonLinkNoFollow . '>'.esc_html($buttonText).'</a>';
				
			}
		}
		$output = '';
		$tippyclass = '';
		$tippyrender = '';
		if ( isset( $settings['tippyTooltip'] ) && $settings['tippyTooltip'] === 'yes' ) {
			/*Tippy Tooltip Render*/
			include ECAFE_PATH. "element/widgets/ecafe-tippy-render.php";
		}
		if(isset($buttonLinkBox) && $buttonLinkBox=='yes'){
			$output .= '<a class="ec-flipbox-wrapper '.esc_attr($contentLayout).' '.esc_attr($tippyclass).'" href="'.$buttonLink.'"' . $buttonLinkTarget . $buttonLinkNoFollow . '>';
		}else{
			$output .= '<div class="ec-flipbox-wrapper '.esc_attr($contentLayout).' '.esc_attr($tippyclass).'" '.$tippyrender.'>';
		}

		$contentAnimationClass='';
		if(isset($contentAnimation) && $contentAnimation == 'yes'){
			$contentAnimationClass = ' ec-content-anim';
		}
		$output .= '<div class="ec-flipbox-wrap '.esc_attr($contentAnimationClass).'">';
			$output .= '<div class="ec-flipbox-front">';
				if(isset($contentAnimation) && $contentAnimation == 'yes'){
					$output .= '<div class="ec-flipbox-front-content">';
				}
						
					$output .= $iconImageOP.$title.$subtitle;

				if(isset($contentAnimation) && $contentAnimation == 'yes'){
					$output .= '</div>';
				}
				$output .= '</div>';
			$output .= '<div class="ec-flipbox-back">';
				if(isset($contentAnimation) && $contentAnimation == 'yes'){
					$output .= '<div class="ec-flipbox-back-content">';
				}

					$output .= $title.$desc.$button;
					
				if(isset($contentAnimation) && $contentAnimation == 'yes'){
						$output .= '</div>';
				}
			$output .= '</div>';
		$output .= '</div>';

		if(isset($buttonLinkBox) && $buttonLinkBox=='yes'){
			$output .= '</a>';
		}else{
			$output .= '</div>';
		}
		
		echo wp_kses_normalize_entities($output);
	}
}