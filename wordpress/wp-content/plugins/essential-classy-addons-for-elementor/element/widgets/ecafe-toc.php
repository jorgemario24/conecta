<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Toc extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-toc';
	}

    public function get_title() {
        return esc_html__('Table of Contents', 'essential-classy-addons-for-elementor');
    }

	public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-toc-icon';
    }

	public function get_script_depends() {
		return [ 'ecafe-toc' ];
    }

	public function get_keywords() {
		return [ 'table of contents','toc' ];
	}

	public function get_categories() {
        return array('essential');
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
				'label' => esc_html__( 'Table of Contents', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'contentSelector',
			[
				'label' => esc_html__( 'Content Selector', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'default' => '',
				'dynamic' => [
					'active' => true,
				],
				'label_block' => true,
			]
		);
		$this->add_control(
			'headingSelector',
			[
				'label' => __( 'Select Tags', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT2,
				'multiple' => true,
				'options' => [
					'h1'  => __( 'H1', 'essential-classy-addons-for-elementor' ),
					'h2' => __( 'H2', 'essential-classy-addons-for-elementor' ),
					'h3' => __( 'H3', 'essential-classy-addons-for-elementor' ),
					'h4' => __( 'H4', 'essential-classy-addons-for-elementor' ),
					'h5' => __( 'H5', 'essential-classy-addons-for-elementor' ),
					'h6' => __( 'H6', 'essential-classy-addons-for-elementor' ),
				],
				'default' => [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ],
				'label_block' => true,
			]
		);
		$this->add_responsive_control(
            'headingsOffset',
            [
                'type' => Controls_Manager::SLIDER,
				'label' => esc_html__('Heading Active Offset ', 'essential-classy-addons-for-elementor'),
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 500,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 1,
				],
				'separator' => 'before',
				'render_type' => 'ui',
            ]
        );
		$this->add_control(
			'isCollapsedClass',
			[
				'label' => esc_html__( 'Collapsed Sub', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
            'scrollSmoothDuration',
            [
                'type' => Controls_Manager::SLIDER,
				'label' => esc_html__('Smooth Scroll Duration', 'essential-classy-addons-for-elementor'),
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 1000,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 420,
				],
				'render_type' => 'ui',
				'separator' => 'before',
            ]
        );
		$this->add_control(
			'fixedPosition',
			[
				'label' => esc_html__( 'Fixed', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
            'fixedOffsetTop',
            [
                'type' => Controls_Manager::SLIDER,
				'label' => esc_html__('Top Offset', 'essential-classy-addons-for-elementor'),
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 500,
						'step' => 1,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 100,
				],
				'render_type' => 'ui',
				'selectors' => [
					'{{WRAPPER}} .is-position-fixed' => 'top: {{SIZE}}{{UNIT}}',
				],
				'condition' => [
					'fixedPosition' => 'yes',
				],
            ]
        );
		$this->add_control(
			'fixedScrollBased',
			[
				'label' => __( 'Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'multiple' => true,
				'options' => [
					'active'  => __( 'Scroll Based', 'essential-classy-addons-for-elementor' ),
					'container'  => __( 'Parent Container Based', 'essential-classy-addons-for-elementor' ),
				],
				'default' => 'active',
				'label_block' => true,
				'condition' => [
					'fixedPosition' => 'yes',
				],
			]
		);
		$this->add_control(
			'afterScrollOffset',
			[
				'label' => __('After Scroll', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 10000,
				'step' => 100,
				'default' => 1000,
				'condition' => [
					'fixedPosition' => 'yes',
					'fixedScrollBased' => 'active',
				],
			]
		);
		$this->add_control(
			'ignoreSelector',
			[	
				'label'       => esc_html__( 'Ignore Selector', 'essential-classy-addons-for-elementor' ),				
				'type'           => Controls_Manager::TEXTAREA,
				'label_block'    => true,
				'description' => __( 'i.e. .class h1,.class h3', 'essential-classy-addons-for-elementor' ),
				'separator' => 'before',
			]
		);
		$this->add_control(
			'layout',
			[
				'label' => __( 'Layout', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'multiple' => true,
				'options' => [
					''  => __( 'Layout 1', 'essential-classy-addons-for-elementor' ),
					'layout-2'  => __( 'Layout 2', 'essential-classy-addons-for-elementor' ),
					'layout-3'  => __( 'Layout 3', 'essential-classy-addons-for-elementor' ),
				],
				'default' => '',
				'label_block' => true,
			]
		);
		$this->add_control(
			'layout3ListType',
			[
				'label' => __( 'List Style Type', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'multiple' => true,
				'options' => [
					'disc'  => __( 'Disc', 'essential-classy-addons-for-elementor' ),
					'circle'  => __( 'Circle', 'essential-classy-addons-for-elementor' ),
					'square'  => __( 'Square', 'essential-classy-addons-for-elementor' ),
					'none'  => __( 'None', 'essential-classy-addons-for-elementor' ),
				],
				'default' => 'disc',
				'label_block' => true,
				'selectors' => [
					'{{WRAPPER}} .ecafe-table-of-content.layout-3 ol' => 'list-style: {{VALUE}};',
				],
				'condition' => [
					'layout' => 'layout-3',
				],
			]
		);
		$this->add_responsive_control(
			'itemMargin',
			[
				'label' => esc_html__( 'Item Gap', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} li.toc-list-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
            'mainWidth',
            [
                'type' => Controls_Manager::SLIDER,
				'label' => esc_html__('TOC Width', 'essential-classy-addons-for-elementor'),
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 700,
						'step' => 10,
					],
				],				
				'render_type' => 'ui',
				'selectors' => [
					'{{WRAPPER}} .ecafe-table-of-content' => 'width: {{SIZE}}{{UNIT}}',
				],
				'separator' => 'before',
            ]
        );
		$this->end_controls_section();

		$this->start_controls_section(
            'itemStyling',
            [
                'label' => esc_html__('Item', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'itemTypography',
				'selector' => '{{WRAPPER}} a.toc-link',				
			]
		);
		$this->start_controls_tabs( 'tabsItemStyle' );
		$this->start_controls_tab(
			'tabItemN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'itemColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.toc-link' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabItemHA',
			[
				'label' => esc_html__( 'Hover / Active', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'itemColorA',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.toc-link.is-active-link,
					{{WRAPPER}} a.toc-link:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
            'itemBeforeLineStyling',
            [
                'label' => esc_html__('Before Line', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition'    => [
					'layout' => '',
				],
            ]
        );
		$this->add_responsive_control(
            'lineWidth',
            [
                'type' => Controls_Manager::SLIDER,
				'label' => esc_html__('Line Width', 'essential-classy-addons-for-elementor'),
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 10,
						'step' => 1,
					],
				],				
				'render_type' => 'ui',
				'selectors' => [
					'{{WRAPPER}} a.toc-link::before' => 'width: {{SIZE}}{{UNIT}}',
				],
            ]
        );
		$this->add_responsive_control(
            'lineOffset',
            [
                'type' => Controls_Manager::SLIDER,
				'label' => esc_html__('Line Offset', 'essential-classy-addons-for-elementor'),
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 50,
						'step' => 1,
					],
				],				
				'render_type' => 'ui',
				'selectors' => [
					'{{WRAPPER}} .toc-list' => 'padding-left: {{SIZE}}{{UNIT}}',
				],
            ]
        );
		$this->start_controls_tabs( 'tabsLineStyle' );
		$this->start_controls_tab(
			'tabLineN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'lineColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.toc-link::before' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabLineA',
			[
				'label' => esc_html__( 'Hover / Active', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'itemLineA',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.toc-link.is-active-link::before,
					{{WRAPPER}} a.toc-link:hover:before' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
            'itemNumberStyling',
            [
                'label' => esc_html__('Number', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition'    => [
					'layout' => 'layout-2',
				],
            ]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'itemNumberTypography',
				'selector' => '{{WRAPPER}} .toc-list-item:before',				
			]
		);
		$this->start_controls_tabs( 'tabsItemNumberStyle' );
		$this->start_controls_tab(
			'tabItemNumberN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'itemNumberColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .toc-list-item:before' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabitemNumberAH',
			[
				'label' => esc_html__( 'Hover / Active', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'itemNumberAH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .toc-list-item.is-active-li:before,
					{{WRAPPER}} .toc-list-item:hover:before' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
            'itemDotsStyling',
            [
                'label' => esc_html__('Dots', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
				'condition'    => [
					'layout' => 'layout-3',
				],
            ]
        );
		$this->add_control(
			'dotsColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ecafe-table-of-content ::marker' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}
	
	 protected function render() {

        $settings = $this->get_settings_for_display();
		$datacollect = [];
		$datacollect['tocSelector'] = '.ecafe-table-of-content';
		$datacollect['contentSelector'] = (!empty($settings["contentSelector"])) ? esc_attr($settings["contentSelector"]) : '.elementor-page';
		$datacollect['headingSelector']= (is_array($settings["headingSelector"])) ? implode(',', $settings["headingSelector"]) : $settings["headingSelector"];
		$datacollect['isCollapsedClass'] ='';
		if(!empty($settings['isCollapsedClass']) && $settings['isCollapsedClass']=='yes'){
			$datacollect['isCollapsedClass'] = 'is-collapsed';
		}
		$datacollect['headingsOffset'] = (!empty($settings['headingsOffset']['size'])) ? $settings['headingsOffset']['size'] : 1;

		$datacollect['scrollSmooth'] = true;
		$datacollect['scrollSmoothDuration'] = (!empty($settings['scrollSmoothDuration']['size'])) ? (int)$settings['scrollSmoothDuration']['size'] : 420;
		$datacollect['positionFixedSelector'] = null;
		if(!empty($settings['fixedPosition']) && $settings['fixedPosition']=='yes'){
			$fixedScrollBased = !empty($settings['fixedScrollBased']) ? $settings['fixedScrollBased'] : 'active';
			$datacollect['positionFixedSelectorCustom'] = esc_attr($fixedScrollBased);
			if($fixedScrollBased === 'active'){
				$afterScrollOffset = !empty($settings['afterScrollOffset']) ? $settings['afterScrollOffset'] : '';
				$datacollect['afterScrollOffset'] = $afterScrollOffset;
			}
		}
		
		$datacollect['hasInnerContainers'] = true;
		if(!empty($settings['ignoreSelector'])){
			$datacollect['ignoreSelector'] =  esc_attr($settings['ignoreSelector']);
		}		

		$layout = !empty($settings['layout']) ? $settings['layout'] : '';

		$output = '<div class="ecafe-table-of-content '.esc_attr($layout).'" data-datacollects="'.htmlspecialchars(json_encode($datacollect), ENT_QUOTES, 'UTF-8').'" ></div>';
		echo $output;
	}
}