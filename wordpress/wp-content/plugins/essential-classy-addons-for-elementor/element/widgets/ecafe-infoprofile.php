<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Infoprofile extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-infoprofile';
	}

    public function get_title() {
        return esc_html__('Info Profile', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-infoprofile-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	
	public function get_keywords() {
		return [ 'info', 'profile','info profile' ];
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
				'label' => esc_html__( 'Info Profile', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'imageSelect',
			[
				'label' => esc_html__( 'Image', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => '',
				],
				'media_type' => 'image',
				'dynamic' => [
					'active'   => true,
				],
			]
		);
		$this->add_control(
			'ipTitle',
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
			'ipTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag('a'),
			]
		);
		$this->add_control(
			'ipTitleLink',
			[
				'label' => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'essential-classy-addons-for-elementor' ),
				'show_external' => true,
				'default' => ['url' => '#',],
				'dynamic' => ['active'=> true,],
				'condition' => [
					'ipTitleTag' => 'a'
				],
			]
		);
		$this->add_control(
			'ipSubTitle',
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
			'ipSubTitleTag',
			[
				'label' => esc_html__( 'Sub Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => \EcafeHelper::getHtmlTag('a'),
			]
		);
		$this->add_control(
			'ipSubTitleLink',
			[
				'label' => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'essential-classy-addons-for-elementor' ),
				'show_external' => true,
				'default' => ['url' => '#',],
				'dynamic' => ['active'=> true,],
				'condition' => [
					'ipSubTitleTag' => 'a'
				],
			]
		);
		$this->add_control(
			'sociallinks',[
				'label'   => esc_html__( 'Social Links', 'essential-classy-addons-for-elementor' ),
				'type'    =>  Controls_Manager::SWITCHER,
				'default' => 'no',
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'separator' => 'before',				
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'rSocialicon',
			[
				'label' => esc_html__( 'Icon Library', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::ICONS,
			]
		);
		$repeater->add_control(
			'rSociallinkType',
			[
				'label' => esc_html__( 'Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'link',
				'options' => [
					'link'  => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),					
					'tel' => esc_html__( 'Tel', 'essential-classy-addons-for-elementor' ),
					'email' => esc_html__( 'E Mail', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$repeater->add_control(
			'rSociallinkLink',
			[
				'label' => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'essential-classy-addons-for-elementor' ),
				'show_external' => true,
				'default' => ['url' => '#',],
				'dynamic' => ['active'=> true,],
				'condition' => [
					'rSociallinkType' => 'link',
				],
			]
		);
		$repeater->add_control(
			'rSociallinkTel',
			[
				'label' => __( 'Tel', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'condition' => [
					'rSociallinkType' => 'tel',
				],
			]
		);
		$repeater->add_control(
			'rSociallinkEmail',
			[
				'label' => esc_html__( 'Email', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'placeholder' => esc_html__( 'Enter Email', 'essential-classy-addons-for-elementor' ),
				'condition' => [
					'rSociallinkType' => 'email',
				],
			]
		);
		$this->add_control(
			'rSocialTabs',
			[
				'label' => '',
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'rSocialicon' => [
							'value' => 'fab fa-facebook',
							'library' => 'fa-brands',
						],
					],
					[
						'rSocialicon' => [
							'value' => 'fab fa-twitter',
							'library' => 'fa-brands',
						],
					],
					[
						'rSocialicon' => [
							'value' => 'fab fa-linkedin',
							'library' => 'fa-brands',
						],
					],
				],
				'condition'   => [
					'sociallinks' => "yes"
				],
			]
		);
		$this->add_responsive_control(
			'ipHeight',		
			[		
				'label' => esc_html__( 'Height', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 800,
					],		
				],
				'separator' => 'before',
				'selectors' => [		
					'{{WRAPPER}}  .ec-info-profile-wrapper' => 'height :{{SIZE}}{{UNIT}};',
				],		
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
				'raw' => '<a href="https://ecaddons.com/elements/info-profile-elementor/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		/*image start*/
		$this->start_controls_section(
			'imagesection',
			[
				'label' => esc_html__( 'Image', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'imagePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'imageTransition',
			[
				'label' => __('Transition', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 10,
				'step' => 0.1,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-image' => 'transition: all {{VALUE}}s;'
				],	
			]
		);
		$this->start_controls_tabs( 'tabsImageStyle' );
		$this->start_controls_tab(
			'tabImageNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_responsive_control(
			'imageSize',
			[
				'label' => __('Background Size', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 500,
				'step' => 10,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-image' => 'background-size:{{VALUE}}%;'
				],	
			]
		);
		$this->add_responsive_control(
			'imageBgPosition',
			[
				'label' => esc_html__( 'Background Position', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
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
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-image' => 'background-position: {{VALUE}};',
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
		$this->add_responsive_control(
			'imageSizeH',
			[
				'label' => __('Background Size', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 500,
				'step' => 10,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-image' => 'background-size:{{VALUE}}%;'
				],	
			]
		);
		$this->add_responsive_control(
			'imageBgPositionH',
			[
				'label' => esc_html__( 'Background Position', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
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
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-image' => 'background-position: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'OverlayImageHeading',
			[
				'label' => esc_html__( 'Image Overlay Styling', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'imageOverlayColor',
			[
				'label' => esc_html__( 'Normal Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-image:after' => 'background: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'imageOverlayColorH',
			[
				'label' => esc_html__( 'Hover Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-image:after' => 'background: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
		/*image end*/

		/*content box start*/
		$this->start_controls_section(
			'contentBoxsection',
			[
				'label' => esc_html__( 'Content Box', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'cbAlign',
			[
				'label' => esc_html__( 'Align Item', 'essential-classy-addons-for-elementor' ),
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
                    '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content' => 'align-items:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'cbJustifyContent',
			[
				'label' => esc_html__( 'Justify Content', 'essential-classy-addons-for-elementor' ),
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
                    '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content' => 'justify-content:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'cbPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->start_controls_tabs( 'tabsCBStyle' );
		$this->start_controls_tab(
			'tabCBN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'cbBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'cbBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content',
			]
		);
		$this->add_responsive_control(
			'cbBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'cbShadowN',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content',
			]
		);
		$this->add_responsive_control(
			'cbOpacity',
			[
				'label' => __('Opacity', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 1,
				'step' => 0.1,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content' => 'opacity:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'cbTransition',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'cbTransform',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-content' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabCBH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'cbBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-content',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'cbBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-content',
			]
		);
		$this->add_responsive_control(
			'cbBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'cbShadowH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-content',
			]
		);
		$this->add_responsive_control(
			'cbOpacityH',
			[
				'label' => __('Opacity', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 1,
				'step' => 0.1,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-content' => 'opacity:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'cbTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-content' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'cbTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-content' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*content box end*/
		
		/*title start*/
		$this->start_controls_section(
			'titlesection',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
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
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'titleTypo',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title',				
			]
		);
		$this->start_controls_tabs( 'tabsTitletyle' );
		$this->start_controls_tab(
			'tabTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'titleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title',
			]
		);
		$this->add_responsive_control(
			'titleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowN',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'titleTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title',
			]
		);
		$this->add_responsive_control(
			'titleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'titleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'titleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title',
			]
		);
		$this->add_responsive_control(
			'titleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'titleTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title',
			]
		);
		$this->add_responsive_control(
			'titleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'titleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*title end*/

		/*sub title start*/
		$this->start_controls_section(
			'subtitlesection',
			[
				'label' => esc_html__( 'Sub Title', 'essential-classy-addons-for-elementor' ),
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
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitleTypo',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title',				
			]
		);
		$this->start_controls_tabs( 'tabssubTitletyle' );
		$this->start_controls_tab(
			'tabsubTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'subtitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'subtitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'subtitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title',
			]
		);
		$this->add_responsive_control(
			'subtitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'subtitleShadowN',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'subtitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'subtitleTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title',
			]
		);
		$this->add_responsive_control(
			'subtitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'subtitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .ec-info-profile-sub-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabsubTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'subtitleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'subtitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'subtitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title',
			]
		);
		$this->add_responsive_control(
			'subtitleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'subtitleShadowH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'subtitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'subtitleTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title',
			]
		);
		$this->add_responsive_control(
			'subtitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'subtitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .ec-info-profile-sub-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*subtitle end*/

		/*social start*/
		$this->start_controls_section(
            'socialStyling',
            [
                'label' => esc_html__('Social', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'socialAlign',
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
					'space-around' => [
						'title' => esc_html__( 'Space Around', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-stretch',
					],
					'space-between' => [
						'title' => esc_html__( 'Space Between', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-stretch',
					],
				],
				'selectors' => [
                    '{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists' => 'justify-content:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'socialPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'socialMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
  			'sIconSize',		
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
					'{{WRAPPER}}  .ec-info-profile-wrapper .eca-social-lists a i:before' => 'font-size :{{SIZE}}px;',
					'{{WRAPPER}}  .ec-info-profile-wrapper .eca-social-lists a svg' => 'width:{{SIZE}}px;height:{{SIZE}}px;',
				],		
  			]		
  		);
		$this->start_controls_tabs( 'tabsSocialtyle' );
		$this->start_controls_tab(
			'tabSocialN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'socialColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a' => 'color: {{VALUE}};',
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'socialBackgroundN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'socialBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a',
			]
		);
		$this->add_responsive_control(
			'socialBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'socialShadowN',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a',
			]
		);
		$this->add_responsive_control(
			'socialTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'socialTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);		
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabSocialBH',
			[
				'label' => esc_html__( 'Box Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'socialColorBH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .eca-social-lists a' => 'color: {{VALUE}};',
					'{{WRAPPER}}  .ec-info-profile-wrapper:hover .eca-social-lists a svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'socialBackgroundBH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper:hover .eca-social-lists a',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'socialBorderBH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .eca-social-lists a',
			]
		);
		$this->add_responsive_control(
			'socialBrBH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover .eca-social-lists a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'socialShadowBH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover .eca-social-lists a',
			]
		);	
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabSocialH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'socialColorh',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}}  .ec-info-profile-wrapper .eca-social-lists a:hover svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'socialBackgroundH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'socialBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a:hover',
			]
		);
		$this->add_responsive_control(
			'socialBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'socialShadowH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a:hover',
			]
		);
		$this->add_responsive_control(
			'socialTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_responsive_control(
			'socialTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-profile-wrapper .eca-social-lists a:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);		
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*social end*/

		/*main box start*/
		$this->start_controls_section(
            'mainBoxStyling',
            [
                'label' => esc_html__('Main Box', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->start_controls_tabs( 'tabsMbStyle' );
		$this->start_controls_tab(
			'tabMbNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'mbBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'mbBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper',
			]
		);
		$this->add_responsive_control(
			'mbBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'mbShadowN',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabMbHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'mbBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-profile-wrapper:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'mbBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover',
			]
		);
		$this->add_responsive_control(
			'mbBrHover',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-profile-wrapper:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'mbShadowH',
				'selector' => '{{WRAPPER}} .ec-info-profile-wrapper:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*main box end*/
	}
	
	 protected function render() {
        $settings = $this->get_settings_for_display();
		$imageOPStart  = $titleOp = $subtitleOp = $socilalist = '';
		if(!empty($settings["imageSelect"]["url"])){
			$imageSelect=$settings['imageSelect']['id'];
			$img = wp_get_attachment_image_src($imageSelect,'full');
			if($img){
				$imgSrc = !empty($img[0]) ? $img[0] : '';;
				$imageId=$settings["imageSelect"]["id"];
							
				$imageOPStart = '<div class="ec-info-profile-image" style="background-image:url('.esc_url($imgSrc).')">';
			}			
		}else{
			$imageOPStart = '<div class="ec-info-profile-image" style="background-image:url(\''.ECAFE_ASSETS_PATH.'images/placeholder.png\')">';
		}

		$imageOPEnd = '</div>';

		$ipTitle=!empty($settings["ipTitle"]) ? $settings["ipTitle"] : '';
		$ipTitleTag=!empty($settings["ipTitleTag"]) ? $settings["ipTitleTag"] : 'h1';
		if(!empty($ipTitle)){
			if($ipTitleTag=='a' && !empty($settings['ipTitleLink']['url'])){
				$this->add_link_attributes( 'ipTitleLink', $settings['ipTitleLink'] );
				$this->add_render_attribute( 'ipTitleLink', 'class', 'ec-info-profile-title' );				
				$titleOp = '<a '.$this->get_render_attribute_string( "ipTitleLink" ).'>'.esc_html($ipTitle).'</a>';
			}else{
				$titleOp = '<'.\EcafeHelper::check_and_validate_html_tag($ipTitleTag).' class="ec-info-profile-title">'.esc_html($ipTitle).'</'.\EcafeHelper::check_and_validate_html_tag($ipTitleTag).'>';
			}			
		}

		$ipSubTitle=!empty($settings["ipSubTitle"]) ? $settings["ipSubTitle"] : '';
		$ipSubTitleTag=!empty($settings["ipSubTitleTag"]) ? $settings["ipSubTitleTag"] : 'h2';
		if(!empty($ipSubTitle)){
			if($ipTitleTag=='a' && !empty($settings['ipSubTitleLink']['url'])){
				$this->add_link_attributes( 'ipSubTitleLink', $settings['ipSubTitleLink'] );
				$this->add_render_attribute( 'ipSubTitleLink', 'class', 'ec-info-profile-sub-title' );				
				$subtitleOp = '<a '.$this->get_render_attribute_string( "ipSubTitleLink" ).'>'.esc_html($ipSubTitle).'</a>';
			}else{
				$subtitleOp = '<'.\EcafeHelper::check_and_validate_html_tag($ipSubTitleTag).' class="ec-info-profile-sub-title">'.esc_html($ipSubTitle).'</'.\EcafeHelper::check_and_validate_html_tag($ipSubTitleTag).'>';
			}			
		}
		$sociallinks = isset($settings['sociallinks']) ? $settings['sociallinks'] : 'no';
		if(!empty($sociallinks) && $sociallinks=='yes'){
			$rSocialicon = '';
			$socilalist .='<ul class="eca-social-lists">';
			foreach($settings["rSocialTabs"] as $item) {
				if(!empty($item['rSocialicon'])){
					ob_start();
					\Elementor\Icons_Manager::render_icon( $item['rSocialicon'] , [ 'aria-hidden' => 'true' ]);
					$rSocialicon = ob_get_contents();
					ob_end_clean();
				}

				$rSociallinkType=!empty($item["rSociallinkType"]) ? $item["rSociallinkType"] : 'link';
				$rSociallinkLink=!empty($item["rSociallinkLink"]["url"]) ? $item["rSociallinkLink"]["url"] : '';
				$rSociallinkTel=!empty($item["rSociallinkTel"]) ? $item["rSociallinkTel"] : '';
				$rSociallinkEmail=!empty($item["rSociallinkEmail"]) ? $item["rSociallinkEmail"] : '';

				$socIconSrc=$socIconLinkTarget=$socIconLinkNoFollow='';
				if($rSociallinkType=='link' && !empty($rSociallinkLink)){
					$socIconLinkTarget = $item['rSociallinkLink']['is_external'] ? ' target="_blank"' : '';
					$socIconLinkNoFollow = $item['rSociallinkLink']['nofollow'] ? ' rel="nofollow"' : '';
					$socIconSrc = esc_url($rSociallinkLink);
				}else if($rSociallinkType=='tel' && !empty($rSociallinkTel)){
					$socIconSrc = 'tel:'.$rSociallinkTel;
				}else if($rSociallinkType=='email'&& !empty($rSociallinkEmail)){
					$socIconSrc = 'mailto:'.$rSociallinkEmail;
				}

				$socilalist .='<li class="eca-social-list">';
					$socilalist .='<a class="elementor-repeater-item-'.esc_attr($item['_id']).'" href="'.esc_url($socIconSrc).'" '.esc_attr($socIconLinkTarget).esc_attr($socIconLinkNoFollow).'>'.$rSocialicon.'</a>';
				$socilalist .='</li>';
			}
			$socilalist .='</ul>';
		}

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
		$Output = '<div class="ec-info-profile-wrapper '.esc_attr($tiltclass).' '.esc_attr($tippyclass).'" '.$tiltrender.' '.$tippyrender.'>';
			$Output .= $imageOPStart;
				$Output .= '<div class="ec-info-profile-content">';
					$Output .= $titleOp;
					$Output .= $subtitleOp;
					$Output .= $socilalist;
				$Output .= '</div>';
			$Output .= $imageOPEnd;
		$Output .= '</div>';
		echo wp_kses_normalize_entities($Output);
	}
}