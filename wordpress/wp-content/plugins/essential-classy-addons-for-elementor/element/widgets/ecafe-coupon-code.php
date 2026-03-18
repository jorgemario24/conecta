<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Coupon_Code extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-coupon-code';
	}

    public function get_title() {
        return esc_html__('Coupon Code', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-coupon-code-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	public function get_script_depends() {
		return [ 'ecafe-coupon-code' ];
    }
	public function get_keywords() {
		return [ 'coupon','code','coupon code','promo code','discount code','voucher code','offer code','deal code' ];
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
				'label' => esc_html__( 'Coupon Code', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'couponCode',
			[
				'label' => esc_html__( 'Coupon Code', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'ECADDONS', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Code', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'buttonText',
			[
				'label' => esc_html__( 'Button Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Copy', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
				'separator' => 'before',
			]
		);
		$this->add_control(
			'buttonCopiedText',
			[
				'label' => esc_html__( 'Button Copied Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Copied', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'couponImage',
			[
				'label' => esc_html__( 'Image', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'media_type' => 'image',
				'dynamic' => [
					'active'   => true,
				],
				'separator' => 'before',
			]
		);
		$this->add_control(
			'couponTitle',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],				
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),				
				'separator' => 'before',
			]
		);
		$this->add_control(
			'couponTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'couponExtraText',
			[
				'label' => esc_html__( 'Extara Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'dynamic' => ['active' => true,],				
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),				
				'separator' => 'before',
			]
		);
		$this->add_control(
			'couponRedirectUrl',
			[
				'label' => esc_html__( 'Redirect URL', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::URL,
				'dynamic' => ['active' => true,],
				'placeholder' => esc_html__( 'Enter URl', 'essential-classy-addons-for-elementor' ),
				'separator' => 'before',
			]
		);
		$this->add_control(
			'couponRedirectUrlType',
			[
				'label' => esc_html__( 'Redirect Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,				
				'options' => [
					'' => esc_html__( 'New Tab', 'essential-classy-addons-for-elementor' ),
					'redirect' => esc_html__( 'Same Tab', 'essential-classy-addons-for-elementor' ),
				],
				'default' => '',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'couponDesign',
			[
				'label' => esc_html__( 'Design Overlay', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,				
				'options' => [
					'' => esc_html__( 'None', 'essential-classy-addons-for-elementor' ),
					'pattern1' => esc_html__( 'Pattern 1', 'essential-classy-addons-for-elementor' ),
				],
				'default' => '',
				'separator' => 'before',
			]
		);
		$this->end_controls_section();

		/*Tilt Effect Options*/
		include ECAFE_PATH. "element/widgets/ecafe-tilt-options.php";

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
				'raw' => '<a href="https://ecaddons.com/elements/coupon-code/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/

		/*style start*/
		$this->start_controls_section(
            'couponCodeStyling',
            [
                'label' => esc_html__('Coupon Code', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'couponCodeBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-coupon',
			]
		);
		$this->add_responsive_control(
			'couponCodePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-coupon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',				
			]
		);
		$this->add_responsive_control(
			'couponCodeTopBottomGap',		
			[		
				'label' => esc_html__( 'Gap', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 100,
					],
				],
				'selectors' => [		
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap' => 'margin:{{SIZE}}{{UNIT}} auto;',
				],		
			]		
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'couponCodeTypo',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-coupon',
			]
		);	
		$this->add_control(
			'couponCodeColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-coupon' => 'color: {{VALUE}};',					
				],
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'couponCodeTextShadow',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-coupon',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'couponCodeButtonStyling',
            [
                'label' => esc_html__('Coupon Code Button', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'ccbPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'ccbMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'ccbWidth',		
			[		
				'label' => esc_html__( 'Min. Width', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px','%'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 300,
					],
					'%' => [		
						'min' => 1,		
						'max' => 100,
						'step' => 1,
					],
				],
				'selectors' => [		
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button' => 'min-width:{{SIZE}}{{UNIT}};',
				],		
			]		
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'ccbTypography',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button',				
			]
		);
		$this->start_controls_tabs( 'tabsCcbStyle' );
		$this->start_controls_tab(
			'tabCcbN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'ccbColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ccbBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ccbBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button',
			]
		);
		$this->add_responsive_control(
			'ccbBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ccbShadowN',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button',
			]
		);
		$this->add_control(
			'ccbTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'ccbTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);		
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabCcbH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'ccbColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ccbBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ccbBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button:hover',
			]
		);
		$this->add_responsive_control(
			'ccbBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ccbShadowH',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button:hover',
			]
		);
		$this->add_control(
			'ccbTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'ccbTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-wrap .ec-cc-button:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);		
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
            'ccImageStyling',
            [
                'label' => esc_html__('Image', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'ccImagePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'ccImageMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
  			'ccImageSize',		
  			[		
  				'label' => esc_html__( 'Image Size', 'essential-classy-addons-for-elementor' ),		
  				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 300,
					],		
				],
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image' => 'width: {{SIZE}}{{UNIT}};',	
				],		
  			]		
  		);		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ccImageBackground',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ccImageBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image',
			]
		);
		$this->add_responsive_control(
			'ccImageBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ccImageShadow',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image',
			]
		);

		$this->add_control(
			'mask_shape_image',
			[
				'label' => esc_html__( 'Mask Image', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-image' => 'mask-image: url({{URL}});-webkit-mask-image: url({{URL}});-webkit-mask-size: 100% 100%;-webkit-mask-repeat: no-repeat;',
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'ccTitleStyling',
            [
                'label' => esc_html__('Title', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'ccTitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'ccTitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'ccTitleTypography',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title',				
			]
		);
		$this->add_control(
			'ccTitleColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ccTitleBackground',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ccTitleBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title',
			]
		);
		$this->add_responsive_control(
			'ccTitleBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ccTitleShadow',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-title',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'ccETStyling',
            [
                'label' => esc_html__('Extra Text', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'ccETPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'ccETMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'ccETTypography',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text',				
			]
		);
		$this->add_control(
			'ccETColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ccETBackground',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ccETBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text',
			]
		);
		$this->add_responsive_control(
			'ccETBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ccETShadow',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-extra-text',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'ccODStyling',
            [
                'label' => esc_html__('Design Overlay', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'couponDesign' => 'pattern1',
				],
            ]
        );
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ccODP1Background',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-dc-left,{{WRAPPER}} .ec-coupon-code-wrapper .ec-cc-dc-right',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'ccBoxStyling',
            [
                'label' => esc_html__('Box', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'ccBoxPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-coupon-code-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ccBoxBackground',
				'types'     => [ 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-coupon-code-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ccBoxBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper',
			]
		);
		$this->add_responsive_control(
			'ccBoxBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-coupon-code-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ccBoxShadow',
				'selector' => '{{WRAPPER}} .ec-coupon-code-wrapper',
			]
		);
		$this->end_controls_section();
		/*style end*/
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
		$buttonText=!empty($settings["buttonText"]) ? $settings["buttonText"] : '';
		$buttonCopiedText=!empty($settings["buttonCopiedText"]) ? $settings["buttonCopiedText"] : '';
		$couponRedirectUrl=!empty($settings["couponRedirectUrl"]["url"]) ? esc_url($settings["couponRedirectUrl"]["url"]) : '';

		$cc["buttonText"] = esc_html($buttonText);
		$cc["buttonCopiedText"] = esc_html($buttonCopiedText);
		$cc["couponRedirectUrl"] = esc_url($couponRedirectUrl);
		$cc["couponRedirectUrlType"]= !empty($settings["couponRedirectUrlType"]) ? esc_attr($settings["couponRedirectUrlType"]) : '';

		$tiltclass = '';
		$tiltrender = '';
		if ( isset( $settings['tiltEffect'] ) && $settings['tiltEffect'] === 'yes' ) {
			/*Tilt Effect Render*/
			include ECAFE_PATH. "element/widgets/ecafe-tilt-render.php";
		}
		$tippyclass = '';
		$tippyrender = '';
		if ( isset( $settings['tippyTooltip'] ) && $settings['tippyTooltip'] === 'yes' ) {
			/*Tippy Tooltip Render*/
			include ECAFE_PATH. "element/widgets/ecafe-tippy-render.php";
		}
		$output = '<div class="ec-coupon-code-wrapper '.esc_attr($tiltclass).' '.esc_attr($tippyclass).'" data-ccoptions=\''.json_encode($cc).'\' '.$tiltrender.' '.$tippyrender.'>';

				if(!empty($settings["couponImage"]["url"])){
					$couponImage=$settings['couponImage']['id'];
					$img = wp_get_attachment_image_src($couponImage,'full');
					$imgSrc = $img[0];
					$imageId=$settings["couponImage"]["id"];
					$imageAlt = get_post_meta($imageId, '_wp_attachment_image_alt', TRUE);
					if(!empty($imageAlt)){
						$imageAlt = get_the_title($imageId);
					}else {
						$imageAlt = 'Image';
					}
					$output .= '<img class="ec-cc-image" src='.esc_url($imgSrc).' alt="'.esc_attr($imageAlt).'" />';
				}
				
				$couponTitle=!empty($settings["couponTitle"]) ? $settings["couponTitle"] : '';
				$couponTitleTag=!empty($settings["couponTitleTag"]) ? $settings["couponTitleTag"] : 'h1';
				if(!empty($couponTitle)){
					$output .= '<'.\EcafeHelper::check_and_validate_html_tag($couponTitleTag).' class="ec-cc-title">'.esc_html($couponTitle).'</'.\EcafeHelper::check_and_validate_html_tag($couponTitleTag).'>';
				}

				$couponCode=!empty($settings["couponCode"]) ? $settings["couponCode"] : '';
				$output .= '<div class="ec-cc-wrap">';
					$output .= '<span class="ec-cc-coupon">'.esc_html($couponCode).'</span>';
					$output .= '<span class="ec-cc-button">'.esc_html($buttonText).'</span>';
				$output .= '</div>';

				$couponExtraText=!empty($settings["couponExtraText"]) ? $settings["couponExtraText"] : '';
				$output .= '<div class="ec-cc-extra-text">'.esc_html($couponExtraText).'</div>';

				$couponDesign=!empty($settings["couponDesign"]) ? $settings["couponDesign"] : '';				
				if(!empty($couponDesign)){
					if($couponDesign == 'pattern1'){
						$output .= '<div class="ec-cc-dc-left"></div>';
						$output .= '<div class="ec-cc-dc-right"></div>';
					}
				}

		$output .= '</div>';

		echo wp_kses_normalize_entities($output);
	}
}