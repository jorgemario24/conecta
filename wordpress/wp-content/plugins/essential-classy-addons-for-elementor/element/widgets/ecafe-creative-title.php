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

class EcafeCreativeTitle extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-creative-title';
	}

    public function get_title() {
        return esc_html__('Creative Title', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-creative-title-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	
	public function get_keywords() {
		return [ 'creative title' ,'title','highlight','title creative'];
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
				'label' => esc_html__( 'Creative Title', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'CREATIVE', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'titleTag',
			[
				'label' => esc_html__( 'Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag('a'),
			]
		);
		$this->add_control(
			'titleLink',
			[
				'label' => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::URL,
				'dynamic' => ['active' => true,],				
				'placeholder' => esc_html__( '#', 'essential-classy-addons-for-elementor' ),
				'default' => [
					'url' => '#',
				],
				'condition' => [
					'titleTag' => 'a'
				]
			]
		);
		$this->add_control(
			'hoverText',
			[
				'label' => esc_html__( 'Hover Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Good Morning', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Hover Text', 'essential-classy-addons-for-elementor' ),				
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'ctSize',		
			[		
				'label' => esc_html__( 'Size', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,	
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 800,
					],
				],
				'devices' => [ 'desktop', 'tablet', 'mobile' ],
				'desktop_default' => [
					'size' => 150,
					'unit' => 'px',
				],
				'tablet_default' => [
					'size' => 80,
					'unit' => 'px',
				],
				'mobile_default' => [
					'size' => 40,
					'unit' => 'px',
				],
				'separator' => 'before',
			  	'selectors'  => [
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span' => 'font-size: {{SIZE}}{{UNIT}} !important;line-height:  {{SIZE}}{{UNIT}} !important;',
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-text' => 'height: calc({{SIZE}}{{UNIT}} / 2);',
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-text:last-child span' => 'margin-top: calc(-{{SIZE}}{{UNIT}} / 2);',
				],	
			]		
		);
		$this->add_responsive_control(
			'ctHoverGap',		
			[		
				'label' => esc_html__( 'Hover Gap', 'essential-classy-addons-for-elementor' ),		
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
				'default' => [
					'unit' => 'px',
					'size' => 30,
				],
				'separator' => 'before',
			  	'selectors'  => [
					'{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text:first-child' => '-webkit-transform: translateY(-{{SIZE}}{{UNIT}});-moz-transform: translateY(-{{SIZE}}{{UNIT}});-o-transform: translateY(-{{SIZE}}{{UNIT}});-ms-transform: translateY(-{{SIZE}}{{UNIT}});transform: translateY(-{{SIZE}}{{UNIT}});',
					'{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text:last-child' => '-webkit-transform: translateY({{SIZE}}{{UNIT}});-moz-transform: translateY({{SIZE}}{{UNIT}});-o-transform: translateY({{SIZE}}{{UNIT}});-ms-transform: translateY({{SIZE}}{{UNIT}});transform: translateY({{SIZE}}{{UNIT}});',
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
				'raw' => '<a href="https://ecaddons.com/elements/creative-text-title-info-elementor/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/

		/*title start*/
		$this->start_controls_section(
			'titlesection',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'titleTypo',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span',				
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
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span',
			]
		);
		$this->add_responsive_control(
			'titleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowN',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'titleTextStrokeN',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-text span',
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
			'titleopacity',
			[
				'label' => __('Opacity', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 1,
				'step' => 0.1,
				'default' => 0.5,
				'selectors' => [
					'{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text' => 'opacity:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'titleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text span' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'titleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text span',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'titleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text span',
			]
		);
		$this->add_responsive_control(
			'titleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'titleShadowH',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text span',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'titleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text span',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'titleTextStrokeH',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper:hover .eca-ct-text span',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*title end*/

		/*hover start*/
		$this->start_controls_section(
			'hoversection',
			[
				'label' => esc_html__( 'Hover Text', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'hoverTextPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'hoverTextMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'hoverTextTypo',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext',				
			]
		);
		$this->add_control(
			'hoverTextColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'hoverTextBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'hoverTextBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext',
			]
		);
		$this->add_responsive_control(
			'hoverTextBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'hoverTextShadow',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'hoverTextTextShadow',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'hoverTextTextStroke',
				'selector' => '{{WRAPPER}} .eca-ct-wrapper .eca-ct-hovertext',
			]
		);
		$this->end_controls_section();
		/*hover end*/
	}
	
	 protected function render() {
        $settings = $this->get_settings_for_display();
		$title= !empty($settings['title']) ? esc_attr($settings['title']) : '';
		$titleTag= !empty($settings['titleTag']) ? $settings['titleTag'] : 'h1';
		$hoverText= !empty($settings['hoverText']) ? esc_attr($settings['hoverText']) : '';

		$output = '';
		if(!empty($title)){
			if($titleTag=='a' && !empty( $settings['titleLink']['url'] )){
				$this->add_link_attributes( 'titlelink', $settings['titleLink'] );
				$this->add_render_attribute( 'titlelink', 'class', 'eca-ct-wrapper' );
				
				$output .= '<'.\EcafeHelper::check_and_validate_html_tag($titleTag).' '.$this->get_render_attribute_string( "titlelink" ).'>';
			}else{
				$output .= '<'.\EcafeHelper::check_and_validate_html_tag($titleTag).' class="eca-ct-wrapper">';
			}
				$output .= '<div class="eca-ct-text"><span>'.esc_html($title).'</span></div>';
				if(!empty($hoverText)){
					$output .= '<div class="eca-ct-hovertext">'.esc_html($hoverText).'</div>';
				}
				$output .= '<div class="eca-ct-text"><span>'.esc_html($title).'</span></div>';
			$output .= '</'.\EcafeHelper::check_and_validate_html_tag($titleTag).'>';
		}

		echo wp_kses_normalize_entities($output);
	}
}