<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Core\Schemes\Typography;
use Elementor\Scheme_Color;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Pods_Plaintext extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-pods-plaintext';
	}

    public function get_title() {
        return esc_html__('Pods : Plain Text', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-pods-icon';
    }

    public function get_categories() {
        return array('ecpods');
    }
	
	public function get_keywords() {
		return [ 'pods', 'pods plain text','plain text','plaintext','text' ];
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
				'label' => esc_html__( 'Pods : Plain Text', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'podsPlainText',
			[
				'label' => esc_html__( 'Select Field', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'label_block' => true,
				'multiple' => false,
				'groups' => \EcafeHelper::ecGetPodsFields('text'),
			]
		);
		$this->add_control(
			'podsPlainTextTag',
			[
				'label' => esc_html__( 'Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag('a'),
			]
		);
		$this->add_control(
			'podsPlainTextLink',
			[
				'label' => esc_html__( 'Select URL Field', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'label_block' => true,
				'multiple' => false,
				'groups' => \EcafeHelper::ecGetPodsFields('website'),
				'condition' => [
					'podsPlainTextTag' => 'a'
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
				'raw' => '<a href="https://ecaddons.com/elements/pods-custom-fields/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		$this->start_controls_section(
            'podsTextStyling',
            [
                'label' => esc_html__('Pods Text', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'podsTextTypography',
				'selector' => '{{WRAPPER}} .ec-pods-plaintext-wrapper .eca-podsplaintext',				
			]
		);
		$this->add_responsive_control(
			'podsTextAlign',
			[
				'label' => esc_html__( 'Text Alignment', 'essential-classy-addons-for-elementor' ),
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
                    '{{WRAPPER}} .ec-pods-plaintext-wrapper .eca-podsplaintext' => 'justify-content:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'podsTextCAlign',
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
					'space-between' => [
						'title' => esc_html__( 'Space Between', 'essential-classy-addons-for-elementor' ),
						'icon' => 'eicon-h-align-stretch',
					],
				],
				'selectors' => [
                    '{{WRAPPER}} .ec-pods-plaintext-wrapper' => 'justify-content:{{VALUE}};',
                ],
			]
		);
		$this->start_controls_tabs( 'tabspodsTextStyle' );
		$this->start_controls_tab(
			'tabpodsTextNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'podsTextColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-pods-plaintext-wrapper .eca-podsplaintext' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabpodsTextHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'podsTextColorHover',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-pods-plaintext-wrapper .eca-podsplaintext:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
            'podsPrefixStyling',
            [
                'label' => esc_html__('Prefix', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'podsPrefixMinWidth',		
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
					'{{WRAPPER}} .eca-pods-prefix' => 'min-width:{{SIZE}}{{UNIT}};',
				],		
			]
		);
		$this->add_responsive_control(
			'podsPrefixMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-pods-prefix' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'podsPrefixTypo',
				'selector' => '{{WRAPPER}} .eca-pods-prefix',				
			]
		);
		$this->add_control(
			'podsPrefixColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eca-pods-prefix' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'podsPostfixStyling',
            [
                'label' => esc_html__('Postfix', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'podsPostfixMinWidth',		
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
					'{{WRAPPER}} .eca-pods-postfix' => 'min-width:{{SIZE}}{{UNIT}};',
				],		
			]
		);
		$this->add_responsive_control(
			'podsPostfixMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-pods-postfix' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'podsPostfixTypo',
				'selector' => '{{WRAPPER}} .eca-pods-postfix',				
			]
		);
		$this->add_control(
			'podsPostfixColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eca-pods-postfix' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
		if( defined('PODS_VERSION') ) {
			$podsPlainText = !empty($settings['podsPlainText']) ? $settings['podsPlainText'] : '';
			if($podsPlainText){
				echo '<div class="ec-pods-plaintext-wrapper">';
					$ecPrefixText = !empty($settings['ecPrefixText']) ? $settings['ecPrefixText'] : '';
					$ecPostfixText = !empty($settings['ecPostfixText']) ? $settings['ecPostfixText'] : '';
					if(!empty($ecPrefixText)){
						echo '<div class="eca-pods-prefix">'.esc_html($ecPrefixText).'</div>';
					}
					$podsPlainTextTag= !empty($settings['podsPlainTextTag']) ? $settings['podsPlainTextTag'] : 'h1';
					if($podsPlainTextTag=='a'){
						if(!empty($settings['podsPlainTextLink'])){							
							echo '<'.\EcafeHelper::check_and_validate_html_tag($podsPlainTextTag).' class="eca-podsplaintext" href=';
								echo pods_field_display( $settings['podsPlainTextLink']);
							echo '>';
									echo pods_field_display( $podsPlainText );
							echo '</'.\EcafeHelper::check_and_validate_html_tag($podsPlainTextTag).'>';
						}
					}else{
						echo '<'.\EcafeHelper::check_and_validate_html_tag($podsPlainTextTag).' class="eca-podsplaintext">';
						echo pods_field_display( $podsPlainText );
						echo '</'.\EcafeHelper::check_and_validate_html_tag($podsPlainTextTag).'>';
					}
					if(!empty($ecPostfixText)){
						echo '<div class="eca-pods-postfix">'.esc_html($ecPostfixText).'</div>';
					}
				echo '</div>';
			}
		}
	}
}