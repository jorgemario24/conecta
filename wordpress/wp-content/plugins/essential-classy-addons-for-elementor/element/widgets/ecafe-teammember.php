<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Teammember extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-teammember';
	}

    public function get_title() {
        return esc_html__('Team Member', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-teammember-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	
	public function get_keywords() {
		return [ 'team','member','team member','team showcase','meet the team','crew','people','contributors' ];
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
				'label' => esc_html__( 'Team Member', 'essential-classy-addons-for-elementor' ),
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
					'layout5'  => esc_html__( 'Layout 5','essential-classy-addons-for-elementor' ),
					'layout6'  => esc_html__( 'Layout 6','essential-classy-addons-for-elementor' ),
					'layout7'  => esc_html__( 'Layout 7','essential-classy-addons-for-elementor' ),
					'layout8'  => esc_html__( 'Layout 8','essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_control(
			'forceVertical',[
				'label'   => esc_html__( 'Mobile Force Vertical', 'essential-classy-addons-for-elementor' ),
				'type'    =>  Controls_Manager::SWITCHER,
				'default' => 'no',
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'condition' => [
					'contentLayout' => 'layout2',
				],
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
				'default' => [
					'url' => '',
				],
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
			'teammemberTitle',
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
			'teammemberTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'teammemberSubTitle',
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
			'teammemberSubTitleTag',
			[
				'label' => esc_html__( 'Sub Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'teammemberDesc',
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
			'boxAlignment',
			[
				'label' => __( 'Content Alignment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => __( 'Left', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-center',
					],
					'flex-end' => [
						'title' => __( 'Right', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:not(.layout2),
					{{WRAPPER}} .ec-teammember-wrap-right,
					{{WRAPPER}} .ec-teammember-wrap-main,
					{{WRAPPER}} .ec-teammember-wrap-bottom' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'boxLongTextAlignment',
			[
				'label' => __( 'Long Text Alignment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => __( 'Left', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => __( 'Right', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:not(.layout2),
					{{WRAPPER}} .ec-teammember-wrap-right,
					{{WRAPPER}} .ec-teammember-wrap-main,
					{{WRAPPER}} .ec-teammember-wrap-bottom' => 'text-align: {{VALUE}};',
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
				'raw' => '<a href="https://ecaddons.com/elements/team-member/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		/*layout2 extra start*/
		$this->start_controls_section(
            'ly2extStyling',
            [
                'label' => esc_html__('Extra', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'contentLayout' => 'layout2',
				],
            ]
        );
		$this->add_control(
			'ly2LeftStyling',
			[
				'label' => esc_html__( 'Left Box', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
			]
		);
		$this->add_control(
			'ly2LeftAlign',
			[
				'label' => __( 'Alignment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => __( 'Left', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-left',
					],
					'center' => [
						'title' => __( 'Center', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-center',
					],
					'flex-end' => [
						'title' => __( 'Right', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-left' => 'align-items: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'ly2LeftWidth',		
			[		
				'label' => esc_html__( 'Width', 'essential-classy-addons-for-elementor' ),		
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
					'{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-left' => 'width:{{SIZE}}{{UNIT}};',
				],
			]		
		);
		$this->add_responsive_control(
			'ly2LeftPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-left' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ly2LeftBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-left',
			]
		);
		$this->add_responsive_control(
			'ly2LeftBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-left' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ly2LeftShadowN',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-left',
			]
		);

		$this->add_control(
			'ly2RightStyling',
			[
				'label' => esc_html__( 'Right Box', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'ly2RightWidth',		
			[		
				'label' => esc_html__( 'Width', 'essential-classy-addons-for-elementor' ),		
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
					'{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-right' => 'width:{{SIZE}}{{UNIT}};',
				],
			]		
		);
		$this->add_responsive_control(
			'ly2RightPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-right' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ly2RightBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-right',
			]
		);
		$this->add_responsive_control(
			'ly2RightBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-right' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ly2RightShadowN',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper.layout2 .ec-teammember-wrap-right',
			]
		);
		$this->end_controls_section();
		/*layout2 extra end*/

		/*layout3 extra start*/
		$this->start_controls_section(
            'ly3extStyling',
            [
                'label' => esc_html__('Extra', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'contentLayout' => 'layout3',
				],
            ]
        );
		$this->add_control(
			'ly3extBgSize',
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
					'{{WRAPPER}} .ec-teammember-wrapper.layout3 .ec-teammember-wrap-main' => 'background-size: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'ly3extBgRepeat',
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
					'{{WRAPPER}} .ec-teammember-wrapper.layout3 .ec-teammember-wrap-main' => 'background-repeat: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'ly3extBgPosition',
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
					'{{WRAPPER}} .ec-teammember-wrapper.layout3 .ec-teammember-wrap-main' => 'background-position: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'ly3extBgColor',
			[
				'label' => esc_html__( 'Overlay Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper.layout3 .ec-teammember-wrap-main:before' => 'background: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
		/*layout3 extra end*/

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
			'iconAlign',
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
				'condition' => [
					'contentLayout' => 'layout8',
				],
				'selectors' => [
                    '{{WRAPPER}} .ec-teammember-wrapper.layout8 .eca-icon-image.eca-icon' => 'justify-content:{{VALUE}};',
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
	  $this->start_controls_tabs( 'tabsIcontyle' );
	  $this->start_controls_tab(
		  'tabIconN',
		  [
			  'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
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
	  $this->end_controls_tab();
	  $this->start_controls_tab(
		  'tabIconH',
		  [
			  'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
		  ]
	  );
	  $this->add_control(
		  'iconColorh',
		  [
			  'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
			  'type' => Controls_Manager::COLOR,
			  'selectors' => [
				  '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover' => 'color: {{VALUE}};',
				  '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover svg' => 'fill: {{VALUE}};',
			  ],
		  ]
	  );
	  $this->add_group_control(
		  Group_Control_Background::get_type(),
		  [
			  'name'      => 'iconBgH',
			  'types'     => [ 'classic', 'gradient' ],
			  'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover',
		  ]
	  );
	  $this->add_group_control(
		  Group_Control_Border::get_type(),
		  [
			  'name' => 'iconBorderH',
			  'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
			  'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover',
		  ]
	  );
	  $this->add_responsive_control(
		  'iconBrH',
		  [
			  'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
			  'type'       => Controls_Manager::DIMENSIONS,
			  'size_units' => [ 'px', '%' ],
			  'selectors'  => [
				  '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
			  ],	
		  ]
	  );
	  $this->add_group_control(
		  Group_Control_Box_Shadow::get_type(),
		  [
			  'name'     => 'iconShadowH',
			  'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover',
		  ]
	  );
	  $this->add_control(
		  'iconTransitionH',
		  [
			  'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
			  'type' => Controls_Manager::TEXT,
			  'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
			  'selectors' => [
				  '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover' => 'transition:{{VALUE}};'
			  ],	
		  ]
	  );
	  $this->add_control(
		  'iconTransformH',
		  [
			  'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
			  'type' => Controls_Manager::TEXT,
			  'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
			  'selectors' => [
				  '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-icon:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
			  ],	
		  ]
	  );		
	  $this->end_controls_tab();
		$this->start_controls_tab(
			'tabIconBH',
			[
				'label' => esc_html__( 'Box Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'iconColorbh',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-icon svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'iconBgBH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-icon',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'iconBorderBH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-icon',
			]
		);
		$this->add_responsive_control(
			'iconBrBH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'iconShadowBH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-icon',
			]
		);
		$this->end_controls_tab();
	  	$this->end_controls_tabs();

		  $this->add_control(
			'maskShapeIcon',
			[
				'label' => esc_html__( 'Mask Image', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::MEDIA,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .eca-icon-image.eca-icon' => 'mask-image: url({{URL}});-webkit-mask-image: url({{URL}});-webkit-mask-size: 100% 100%;-webkit-mask-repeat: no-repeat;',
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
		$this->add_control(
			'ecTeam8Overflow',
			[
				'label' => esc_html__( 'Overflow Visible', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'  => __( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => __( 'Disable', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper.layout1' => 'overflow:visible;',
				],
				'condition' => [
					'contentLayout' => 'layout1',
				],
			]
		);
		$this->add_responsive_control(
			'imageWidth',		
			[		
				'label' => esc_html__( 'Width', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px','%'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 700,
						'step' => 1,
					],
					'%' => [		
						'min' => 1,		
						'max' => 150,
						'step' => 1,
					],		
				],
				'selectors' => [		
					'{{WRAPPER}} .ec-teammember-wrapper.layout1 .eca-icon-image.eca-image' => 'width:{{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'ecTeam8Overflow' => 'yes',
					'contentLayout' => 'layout1',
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
		$this->start_controls_tabs( 'tabsImagetyle' );
		$this->start_controls_tab(
			'tabImageNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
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
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-image:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'imageBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-image:hover',
			]
		);
		$this->add_responsive_control(
			'imageBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-image:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'imageShadowH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-image:hover',
			]
		);
		$this->add_control(
			'imageTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-image:hover' => 'transition:{{VALUE}};'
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-icon-image.eca-image:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabImageBoxHover',
			[
				'label' => esc_html__( 'BoxHover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'imageBgBH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-image',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'imageBorderBH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-image',
			]
		);
		$this->add_responsive_control(
			'imageBrBH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'imageShadowBH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-image',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'titleTypo',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title',				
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title',
			]
		);
		$this->add_responsive_control(
			'titleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowN',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title',
			]
		);
		$this->add_control(
			'titleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title' => 'transition:{{VALUE}};'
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabTitleBoxHover',
			[
				'label' => esc_html__( 'Box Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'titleColorBH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgBH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderBH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
			]
		);
		$this->add_responsive_control(
			'titleBrBH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowBH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowBH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
			]
		);
		$this->add_responsive_control(
			'titleBrHover',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover',
			]
		);
		$this->add_control(
			'titleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'titleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-title:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();		
		$this->end_controls_tabs();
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitleTypo',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title',				
			]
		);
		$this->start_controls_tabs( 'tabsSubTitletyle' );
		$this->start_controls_tab(
			'tabSubTitleNorm',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'subtitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'subtitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title',
			]
		);
		$this->add_responsive_control(
			'subtitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'subtitleShadowN',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'subtitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title',
			]
		);
		$this->add_control(
			'subtitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title' => 'transition:{{VALUE}};'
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabSubTitleBoxHover',
			[
				'label' => esc_html__( 'Box Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'subtitleColorBH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-sub-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'subtitleBgBH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'subtitleBorderBH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-sub-title',
			]
		);
		$this->add_responsive_control(
			'subtitleBrBH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-sub-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'subtitleShadowBH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-sub-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'subtitleTextShadowBH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-sub-title',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabSubTitleHover',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'subtitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'subtitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover',
			]
		);
		$this->add_responsive_control(
			'subtitleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'subtitleShadowH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'subtitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover',
			]
		);
		$this->add_control(
			'subtitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'subtitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-sub-title:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*subtitle end*/

		/*desc start*/
		$this->start_controls_section(
            'descriptionStyling',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc,
					{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc,
					{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'descTypo',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc,
				{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc p',				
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
                    '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc,
					{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc p' => 'text-align:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'descConAlign',
			[
				'label' => esc_html__( 'Content Alignment', 'essential-classy-addons-for-elementor' ),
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
                    '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc,
					{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc p' => 'justify-content:{{VALUE}};',
                ],
			]
		);
		$this->start_controls_tabs( 'tabsDesctyle' );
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc,
					{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'descBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'descBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc',
			]
		);
		$this->add_responsive_control(
			'descBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'descShadowN',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'descTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc',
			]
		);
		$this->add_control(
			'descTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc' => 'transition:{{VALUE}};'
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabDescBoxHover',
			[
				'label' => esc_html__( 'Box Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'descColorBH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-desc,
					{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-desc p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'descBgBH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'descBorderBH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-desc',
			]
		);
		$this->add_responsive_control(
			'descBrBH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'descShadowBH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'descTextShadowBH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-teammember-desc',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover,
					{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'descBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'descBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover',
			]
		);
		$this->add_responsive_control(
			'descBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'descShadowH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'descTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover',
			]
		);
		$this->add_control(
			'descTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover' => 'transition:{{VALUE}};'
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-teammember-desc:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*desc end*/

		/*social start*/
		$this->start_controls_section(
            'socialStyling',
            [
                'label' => esc_html__('Social', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'socialPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}}  .ec-teammember-wrapper .eca-social-lists li a i:before' => 'font-size :{{SIZE}}px;',
					'{{WRAPPER}}  .ec-teammember-wrapper .eca-social-lists li a svg' => 'width:{{SIZE}}px;height:{{SIZE}}px;',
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
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a' => 'color: {{VALUE}};',
					'{{WRAPPER}}  .ec-teammember-wrapper .eca-social-lists li a svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'socialBackgroundN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a',
				'condition' => [
					'buttonHoverEffectH!' => 'yes',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'socialBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a',
			]
		);
		$this->add_responsive_control(
			'socialBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'socialShadowN',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a',
			]
		);
		$this->add_control(
			'socialTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'socialTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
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
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-social-lists li a' => 'color: {{VALUE}};',
					'{{WRAPPER}}  .ec-teammember-wrapper:hover .eca-social-lists li a svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'socialBackgroundBH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-social-lists li a',
				'condition' => [
					'buttonHoverEffectH!' => 'yes',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'socialBorderBH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-social-lists li a',
			]
		);
		$this->add_responsive_control(
			'socialBrBH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover .eca-social-lists li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'socialShadowBH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover .eca-social-lists li a',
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
			'socialColorh',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}}  .ec-teammember-wrapper .eca-social-lists li a:hover svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'socialBackgroundH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a:hover',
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
				'name' => 'socialBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a:hover',
			]
		);
		$this->add_responsive_control(
			'socialBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'socialShadowH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a:hover',
			]
		);
		$this->add_control(
			'socialTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'socialTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper .eca-social-lists li a:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);		
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*social end*/

		/*box content*/
		$this->start_controls_section(
            'boxContentStyling',
            [
                'label' => esc_html__('Box Content', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'boxContentPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'boxContentMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->start_controls_tabs( 'tabsboxContentStyle' );
		$this->start_controls_tab(
			'tabboxContentNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'boxContentBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'boxContentBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper',
			]
		);
		$this->add_responsive_control(
			'boxContentBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'boxContentShadowN',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper',
			]
		);
		$this->add_control(
			'boxContentTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'boxContentTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabboxContentHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'boxEffect',
			[
				'label' => esc_html__( 'Hover Effect', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'  => esc_html__( 'None', 'essential-classy-addons-for-elementor' ),					
					'boxeffectleft' => esc_html__( 'Left', 'essential-classy-addons-for-elementor' ),					
					'boxeffectright' => esc_html__( 'Right', 'essential-classy-addons-for-elementor' ),					
					'boxeffecttop' => esc_html__( 'Top', 'essential-classy-addons-for-elementor' ),					
					'boxeffectbottom' => esc_html__( 'Bottom', 'essential-classy-addons-for-elementor' ),					
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'boxContentBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper:hover,
				{{WRAPPER}} .ec-teammember-wrapper.layout6:hover .eca-social-lists',
				'condition' => [
					'boxEffect' => 'none',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'boxContentBgHoverEffect',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-teammember-wrapper .ec-effects',
				'condition' => [
					'boxEffect!' => 'none',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'boxContentBorderHover',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover,
				{{WRAPPER}} .ec-teammember-wrapper.layout6:hover .eca-social-lists',
			]
		);
		$this->add_responsive_control(
			'boxContentBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover,
					{{WRAPPER}} .ec-teammember-wrapper.layout6:hover .eca-social-lists' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'boxContentShadowH',
				'selector' => '{{WRAPPER}} .ec-teammember-wrapper:hover,
				{{WRAPPER}} .ec-teammember-wrapper.layout6:hover .eca-social-lists',				
			]
		);
		$this->add_control(
			'boxContentTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover,
					{{WRAPPER}} .ec-teammember-wrapper.layout6:hover .eca-social-lists' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'boxContentTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-teammember-wrapper:hover,
					{{WRAPPER}} .ec-teammember-wrapper.layout6:hover .eca-social-lists' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*box content*/
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
		$contentLayout=!empty($settings["contentLayout"]) ? $settings["contentLayout"] : 'layout1';
		$forceVerticalClass = '';
		$forceVertical= isset($settings["forceVertical"]) ? $settings["forceVertical"] : '';
		if(isset($forceVertical) && $forceVertical=='yes'){
			$forceVerticalClass = ' ec-team-force-vertical-mobile';
		}
		$iconImage=!empty($settings["iconImage"]) ? $settings["iconImage"] : 'icon';
		$iconLibrary=!empty($settings["iconLibrary"]) ? $settings["iconLibrary"] : '';
		$imageSelect=!empty($settings["imageSelect"]) ? $settings["imageSelect"] : '';	

		$iconImageOP = $title = $subtitle = $desc = $socilalist = $imgSrc = '';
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
					if($img){
						$imgSrc = $img[0];
						$imageId=$settings["imageSelect"]["id"];
						$imageAlt = get_post_meta($imageId, '_wp_attachment_image_alt', TRUE);
						if(!empty($imageAlt)){
							$imageAlt = get_the_title($imageId);
						}else{
							$imageAlt = 'Image';
						}
						$iconImageOP = '<img class="eca-icon-image eca-image" src='.esc_url($imgSrc).' alt="'.esc_attr($imageAlt).'" />';
					}
					
				}
			}
		}

		$teammemberTitle=!empty($settings["teammemberTitle"]) ? $settings["teammemberTitle"] : '';
		$teammemberTitleTag=!empty($settings["teammemberTitleTag"]) ? $settings["teammemberTitleTag"] : 'h1';
		if(!empty($teammemberTitle)){
			$title = '<'.\EcafeHelper::check_and_validate_html_tag($teammemberTitleTag).' class="eca-teammember-title">'.esc_html($teammemberTitle).'</'.\EcafeHelper::check_and_validate_html_tag($teammemberTitleTag).'>';
		}

		$teammemberSubTitle=!empty($settings["teammemberSubTitle"]) ? $settings["teammemberSubTitle"] : '';
		$teammemberSubTitleTag=!empty($settings["teammemberSubTitleTag"]) ? $settings["teammemberSubTitleTag"] : 'h2';
		if(!empty($teammemberSubTitle)){
			$subtitle = '<'.\EcafeHelper::check_and_validate_html_tag($teammemberSubTitleTag).' class="eca-teammember-sub-title">'.esc_html($teammemberSubTitle).'</'.\EcafeHelper::check_and_validate_html_tag($teammemberSubTitleTag).'>';
		}
		
		$teammemberDesc=!empty($settings["teammemberDesc"]) ? $settings["teammemberDesc"] : '';
		if(!empty($teammemberDesc)){
			$desc = '<div class="eca-teammember-desc">'.wp_kses_post($teammemberDesc).'</div>';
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
					$socIconSrc = $rSociallinkLink;
				}else if($rSociallinkType=='tel' && !empty($rSociallinkTel)){
					$socIconSrc = 'tel:'.$rSociallinkTel;
				}else if($rSociallinkType=='email'&& !empty($rSociallinkEmail)){
					$socIconSrc = 'mailto:'.$rSociallinkEmail;
				}

				$socilalist .='<li class="eca-social-list">';
					$buttonHoverEffectH = (isset($settings['buttonHoverEffectH']) && $settings['buttonHoverEffectH'] == 'yes') ? 'eca-button-hover-effect '.esc_attr($settings['buttonEffectPosH']) : '';
					$socilalist .='<a class="elementor-repeater-item-'.esc_attr($item['_id']).' '.esc_attr($buttonHoverEffectH).'" href="'.esc_url($socIconSrc).'" '.esc_attr($socIconLinkTarget).esc_attr($socIconLinkNoFollow).'>'.$rSocialicon.'</a>';
				$socilalist .='</li>';
			}
			$socilalist .='</ul>';
		}

		$boxEffect = !empty($settings['boxEffect']) ? $settings['boxEffect'] : '';

		$boxEffectClass='';
		if(!empty($boxEffect) && $boxEffect != 'none'){
			$boxEffectClass=' ecboxeffectenable '.$boxEffect;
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

		$output = '<div class="ec-teammember-wrapper '.esc_attr($contentLayout).' '.esc_attr($boxEffectClass).' '.esc_attr($forceVerticalClass).' '.esc_attr($tiltclass).' '.esc_attr($tippyclass).'" '.$tiltrender.' '.$tippyrender.'>';
			if($contentLayout == 'layout1'){
				$output .= $iconImageOP.$title.$subtitle.$desc.$socilalist;
			}else if($contentLayout == 'layout2'){
				$output .= '<div class="ec-teammember-wrap-left">'.$iconImageOP.'</div>';
				$output .= '<div class="ec-teammember-wrap-right">'.$title.$subtitle.$desc.$socilalist.'</div>';
			}else if($contentLayout == 'layout3'){
				$output .= '<div class="ec-teammember-wrap-main" style="background-image:url('.$imgSrc.')">'.$title.$desc.'<div class="ec-teammember-wrap-hover">'.$subtitle.$socilalist.'</div></div>';
				
			}else if($contentLayout == 'layout4' || $contentLayout == 'layout5'){
				$output .= '<div class="ec-teammember-wrap-main">'.$iconImageOP.$subtitle.$socilalist.'<div class="ec-teammember-wrap-bottom">'.$title.$desc.'</div></div>';
			}else if($contentLayout == 'layout6'){
				$output .= '<div class="ec-teammember-wrap-main">'.$iconImageOP.$title.$subtitle.$desc.$socilalist.'</div>';
			}else if($contentLayout == 'layout7'){
				$output .= '<div class="ec-teammember-wrap-main">';
					$output .= $iconImageOP;
					$output .= '<div class="ec-teammember-wrap-in">'.$title.$socilalist.'</div>';
					$output .=$subtitle.$desc;
				$output .= '</div>';
			}else if($contentLayout == 'layout8'){
				$output .= '<div class="ec-teammember-wrap-main">'.$iconImageOP.'<div class="ec-teammember-wrap-bottom">'.$title.$subtitle.$desc.$socilalist.'</div></div>';
			}

			if(!empty($settings['boxEffect']) && $settings['boxEffect'] != 'none'){
				$output .= '<div class="ec-effects"></div>';
			}
		$output .= '</div>';

		echo wp_kses_normalize_entities($output);
	}
}