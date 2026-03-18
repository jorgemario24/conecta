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

class EcafeCopyright extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-copyright';
	}

    public function get_title() {
        return esc_html__('Copyright', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-copyright-icon';
    }

    public function get_categories() {
        return array('essential');
    }

	public function get_keywords() {
		return [ 'year','copyright','copy right','footer' ];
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
				'label' => esc_html__( 'Copyright', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'crType',
			[
				'label' => esc_html__( 'Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'text',
				'options' => [
					'year'  => esc_html__( 'Year', 'essential-classy-addons-for-elementor' ),
					'text' => esc_html__( 'Text', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$repeater->add_control(
			'crIcon',
			[
				'label' => esc_html__( 'Icon', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'far fa-copyright',
					'library' => 'solid',
				],
				'condition' => [
					'crType' => 'year',
				],	
			]
		);
		$repeater->add_control(
			'crText',
			[
				'label' => esc_html__( 'Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'All rights reserved.' , 'essential-classy-addons-for-elementor' ),
				'dynamic' => ['active' => true,],
				'label_block' => true,
				'condition' => [
					'crType' => 'text',
				],
			]
		);
		$repeater->add_responsive_control(
			'crLoopMargin',
			[
				'label' => esc_html__( 'Loop Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}}' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$repeater->add_responsive_control(
			'crLoopIMargin',
			[
				'label' => esc_html__( 'Loop Icon Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}} i,
					{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}} svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'crType' => 'year',
				],
			]
		);
		$repeater->add_control(
			'crColor',
			[
				'label' => esc_html__( 'Normal Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}}' => 'color: {{VALUE}};',
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}} svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$repeater->add_control(
			'crColorH',
			[
				'label' => esc_html__( 'Hover Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}}:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}}:hover svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$repeater->add_control(
			'crLColor',
			[
				'label' => esc_html__( 'Link Normal Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}} a' => 'color: {{VALUE}};',
				],
				'condition' => [
					'crType' => 'text',
				],
			]
		);
		$repeater->add_control(
			'crLColorH',
			[
				'label' => esc_html__( 'Link Hover Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop{{CURRENT_ITEM}} a:hover' => 'color: {{VALUE}};',
				],
				'condition' => [
					'crType' => 'text',
				],
			]
		);
		$this->add_control(
			'crLists',
			[
				'label' => '',
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'crType' => 'year',	
					],
					[
						'crType' => 'text',
						'crText' => esc_html__( 'All rights reserved.', 'essential-classy-addons-for-elementor' ),
					],
				],
				'title_field' => '{{{ crType }}}',
			]
		);
		$this->add_control(
			'crlistsoneline',
			[
				'label' => esc_html__( 'Text in One Line', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'  => __( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => __( 'Disable', 'essential-classy-addons-for-elementor' ),
				'separator' => 'before',
				'default' => 'no',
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
				'raw' => '<a href="https://ecaddons.com/elements/copyright-year-dynamically-in-elementor-widget/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/
		
		$this->start_controls_section(
            'crStyling',
            [
                'label' => esc_html__('Copyright','essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'crAlign',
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
                    '{{WRAPPER}} .ec-copyright-wrapper' => 'justify-content:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'crMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'crLMargin',
			[
				'label' => esc_html__( 'Loop Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper .ec-cr-loop' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'crTypography',
				'label' => esc_html__( 'General Typography', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-copyright-wrapper',				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'crLinkTypography',
				'label' => esc_html__( 'Link Typography', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-copyright-wrapper a',				
			]
		);
		$this->add_responsive_control(
			'crSize',		
			[		
				'label' => esc_html__( 'Size', 'essential-classy-addons-for-elementor' ),		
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
					'size' => 20,
				],
				'selectors' => [		
					'{{WRAPPER}} .ec-copyright-wrapper i' => 'font-size:{{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ec-copyright-wrapper svg' => 'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}};',
				],
			]		
		);
		$this->add_control(
			'crColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-copyright-wrapper,{{WRAPPER}} .ec-copyright-wrapper a' => 'color: {{VALUE}};',
					'{{WRAPPER}} .ec-copyright-wrapper svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}
	
	
	protected function render() {
        $settings = $this->get_settings_for_display();		
		$output = '';
		if ( $settings['crLists'] ) {
			$i=0;
			$oneline = $settings['crlistsoneline'] === 'yes' ? 'ec-cp-one-line' : '';
			$output .= '<div class="ec-copyright-wrapper '.esc_attr( $oneline ).'">';
				foreach($settings['crLists'] as $item){
					$output .= '<div class="ec-cr-loop elementor-repeater-item-' . esc_attr($item['_id']) . '">';
						if($item['crType'] == 'year'){
							if($item['crIcon']){
								ob_start();
								\Elementor\Icons_Manager::render_icon($item['crIcon'], [ 'aria-hidden' => 'true' ]);
								$output .= ob_get_contents();
								ob_end_clean();	
							}							
							$output .= date('Y');
						}
						if($item['crType'] == 'text' && !empty($item['crText'])){							
							$output .= wp_kses_post($item['crText']);
						}
						$output .= '</div>';					
					$i++;					
				}
			$output .= '</div>';
		}
		echo wp_kses_normalize_entities($output);
	}
}