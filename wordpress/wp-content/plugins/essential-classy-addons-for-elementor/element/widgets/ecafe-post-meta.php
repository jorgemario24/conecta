<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Core\Schemes\Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_Post_Meta extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-post-meta';
	}

    public function get_title() {
        return esc_html__('Post Meta', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-post-meta-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	
	public function get_keywords() {
		return [ 'post' ,'meta','post meta' ,'date' ,'time','taxonomies','author','comment'];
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
				'label' => esc_html__( 'Post Meta', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'metaLayout',
			[
				'label' => esc_html__( 'Layout', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'ecvertical',
				'options' => [
					'ecvertical'  => esc_html__( 'Vertical', 'essential-classy-addons-for-elementor' ),					
					'echorizontal' => esc_html__( 'Horizontal', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$repeater = new \Elementor\Repeater();		
		$repeater->add_control(
			'metaGet',[
				'label' => esc_html__( 'Get','essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'Author',
				'options' => [
					'Author' => esc_html__( 'Author','essential-classy-addons-for-elementor' ),
					'Date' => esc_html__( 'Date','essential-classy-addons-for-elementor' ),
					'Time' => esc_html__( 'Time','essential-classy-addons-for-elementor' ),
					'Taxonomies' => esc_html__( 'Taxonomies','essential-classy-addons-for-elementor' ),					
					'Comment' => esc_html__( 'Comment','essential-classy-addons-for-elementor' ),		
				],
			]
		);
		$repeater->add_control(
			'metaText',
			[
				'label' => esc_html__( 'Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
			]
		);
		$repeater->add_control(
			'metaGetAuthorAvatar',
			[
				'label' => esc_html__( 'Avatar', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'yes',
				'condition' => [
					'metaGet' => 'Author',
				],
			]
		);
		$repeater->add_control(
			'metaGetAuthorName',
			[
				'label' => esc_html__( 'Author Name', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'yes',
				'condition' => [
					'metaGet' => 'Author',
				],
			]
		);
		$repeater->add_control(
			'metaGetAuthorLink',
			[
				'label' => esc_html__( 'Link', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Hide', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
				'condition' => [
					'metaGet' => 'Author',
				],
			]
		);
		$repeater->add_control(
			'dateLastUpdate',
			[
				'label' => esc_html__( 'Last Update', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Hide', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
				'condition' => [
					'metaGet' => 'Date',
				],
			]
		);
		$repeater->add_control(
			'timeLastUpdate',
			[
				'label' => esc_html__( 'Last Update', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'essential-classy-addons-for-elementor' ),
				'label_off' => esc_html__( 'Hide', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
				'condition' => [
					'metaGet' => 'Time',
				],
			]
		);
		$repeater->add_control(
			'metaGetTaxonomy',
			[
				'label' => esc_html__( 'Taxonomy', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'category',
				'options' => \EcafeHelper::getTaxonomiesList(),
				'condition' => [
					'metaGet' => 'Taxonomies',
				],
			]
		);
		$repeater->add_control(
			'metaGetTaxonomySep',
			[
				'label' => esc_html__( 'Seprator', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__(',', 'essential-classy-addons-for-elementor'),
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-taxonomie:not(:last-child):after' => 'content:"{{VALUE}}";',
				],
				'condition' => [
					'metaGet' => 'Taxonomies',
				],
			]
		);
		$repeater->add_control(
			'metaGetTaxonomySepColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-taxonomie:not(:last-child):after' => 'color: {{VALUE}};',
				],
				'condition' => [
					'metaGet' => 'Taxonomies',
				],
			]
		);
		$repeater->add_control(
			'metaGetTaxonomyLimit',
			[
				'label' => esc_html__('Max.', 'essential-classy-addons-for-elementor'),
				'type' => Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 10,
				'step' => 1,
				'default' => 2,
				'condition' => [
					'metaGet' => 'Taxonomies',
				],
			]
		);
		$repeater->add_control(
			'metaGetc1',
			[
				'label' => esc_html__( 'No Comments', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('No Comments', 'essential-classy-addons-for-elementor'),
				'condition' => [
					'metaGet' => 'Comment',
				],
			]
		);
		$repeater->add_control(
			'metaGetc2',
			[
				'label' => esc_html__( '1 Comment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('Comment', 'essential-classy-addons-for-elementor'),
				'condition' => [
					'metaGet' => 'Comment',
				],
			]
		);
		$repeater->add_control(
			'metaGetc3',
			[
				'label' => esc_html__( 'Multi Comments', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('Comments', 'essential-classy-addons-for-elementor'),
				'condition' => [
					'metaGet' => 'Comment',
				],
			]
		);
		$this->add_control(
            'metaGetList',
            [
				'label' => esc_html__( 'List', 'essential-classy-addons-for-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'metaGet' => 'Author',
                    ],
                    [
                        'metaGet' => 'Date',
                    ],						
					[
                       'metaGet' => 'Time',
                    ],	
                    [
                        'metaGet' => 'Taxonomies',
                    ],
					[
                        'metaGet' => 'Comment',
                    ],
                ],                
				'fields' => $repeater->get_controls(),
                'title_field' => '{{{ metaGet }}}',
            ]
        );
		$this->add_control(
			'boxAlign',
			[
				'label' => esc_html__( 'Box Alignment', 'essential-classy-addons-for-elementor' ),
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
					'{{WRAPPER}} .ec-post-meta-wrapper' => 'justify-content: {{VALUE}};',
				],
				'separator' => 'before',
				'label_block' => false,				
			]
		);
		$this->add_control(
			'textAlign',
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
					'{{WRAPPER}} .ec-post-meta-wrapper > div,{{WRAPPER}} .ec-post-meta-wrapper.ecvertical > div.ec-post-meta-author a' => 'align-items: {{VALUE}};',
				],
				'condition'   => [
					'metaLayout' => 'ecvertical',
				],
				'label_block' => false,				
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
				'raw' => '<a href="https://ecaddons.com/docs/post-meta-blog-builder-tutorial/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/

		/*general start*/
		$this->start_controls_section(
            'generalStyling',
            [
                'label' => esc_html__('General', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'generalTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper,{{WRAPPER}}  .ec-post-meta-wrapper a',
			]
		);
		$this->add_control(
			'generalColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper,{{WRAPPER}}  .ec-post-meta-wrapper a' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'metaItemHeading',
			[
				'label' => esc_html__( 'Meta Item', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'metaIPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper > div' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'metaIMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper > div' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->start_controls_tabs( 'tabsmetaI' );
		$this->start_controls_tab(
			'metaIN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'metaIBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper > div',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'metaIBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper > div',
			]
		);
		$this->add_responsive_control(
			'metaIBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper > div' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'metaIShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper > div',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'metaIH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'metaIBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper > div:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'metaIBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper > div:hover',
			]
		);
		$this->add_responsive_control(
			'metaIBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper > div:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'metaIShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper > div:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*general end*/

		/*author start*/
		$this->start_controls_section(
            'authorStyling',
            [
                'label' => esc_html__('Author', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'aLabelHeading',
			[
				'label' => esc_html__( 'Label', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
			]
		);
		$this->add_responsive_control(
			'aLabelMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'aLabelPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'aLabelTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label',				
			]
		);
		$this->start_controls_tabs( 'tabsaLabel' );
		$this->start_controls_tab(
			'aLabelN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'aLabelColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label' => 'color: {{VALUE}}',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'aLabelBg',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'aLabelBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'aLabelBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'aLabelShadow',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'aLabelTextShadow',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'aLabelH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'aLabelColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-label' => 'color: {{VALUE}}',
				],
				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'aLabelBgH',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'aLabelBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'aLabelBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'aLabelShadowH',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-label',				
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'aLabelTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'aAvatarHeading',
			[
				'label' => esc_html__( 'Avatar', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'avatarMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'avatarPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'avatarSize',		
			[		
				'label' => esc_html__( 'Size', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
			  'size_units' => [ 'px','%'],		
			  'range' => [		
				  'px' => [		
					  'min' => 1,		
					  'max' => 200,
				  ],
				  '%' => [		
					  'min' => 1,		
					  'max' => 100,
					  'step' => 1,
				  ],
			  ],
			  'selectors' => [		
				  '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author img' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]		
		);
		$this->start_controls_tabs( 'tabsAvatarStyle' );
		$this->start_controls_tab(
			'tabAvatarN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'avatarBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author img',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'avatarBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author img',
			]
		);
		$this->add_responsive_control(
			'avatarBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'avatarShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author img',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabAvatarHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'avatarBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover img',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'avatarBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover img',
			]
		);
		$this->add_responsive_control(
			'avatarBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'avatarShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover img',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'aUsernameHeading',
			[
				'label' => esc_html__( 'Username', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'aUsernameMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'aUsernamePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'aUsernameTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname',				
			]
		);
		$this->start_controls_tabs( 'tabsaUsernameStyle' );
		$this->start_controls_tab(
			'tabaUsernameN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'aUsernameColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'aUsernameBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'aUsernameBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname',
			]
		);
		$this->add_responsive_control(
			'aUsernameBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'aUsernameShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author .ec-post-meta-authorname',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabaUsernameHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'aUsernameColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-authorname' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'aUsernameBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-authorname',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'aUsernameBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-authorname',
			]
		);
		$this->add_responsive_control(
			'aUsernameBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-authorname' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'aUsernameShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-author:hover .ec-post-meta-authorname',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*author end*/

		/*date start*/
		$this->start_controls_section(
            'dateStyling',
            [
                'label' => esc_html__('Date', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'dLabelHeading',
			[
				'label' => esc_html__( 'Label', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
			]
		);
		$this->add_responsive_control(
			'dLabelMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'dLabelPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'dLabelTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label',				
			]
		);
		$this->start_controls_tabs( 'tabsdLabel' );
		$this->start_controls_tab(
			'dLabelN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'dLabelColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label' => 'color: {{VALUE}}',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'dLabelBg',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'dLabelBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'dLabelBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'dLabelShadow',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'dLabelTextShadow',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'dLabelH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'dLabelColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-label' => 'color: {{VALUE}}',
				],
				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'dLabelBgH',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'dLabelBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'dLabelBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'dLabelShadowH',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-label',				
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'dLabelTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'dateHeading',
			[
				'label' => esc_html__( 'Date', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'dateMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'datePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'dateTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get',				
			]
		);
		$this->start_controls_tabs( 'tabsdateStyle' );
		$this->start_controls_tab(
			'tabdateN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'dateColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'dateBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'dateBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get',
			]
		);
		$this->add_responsive_control(
			'dateBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'dateShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date .ec-post-meta-date-get',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabdateHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'dateColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-date-get' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'dateBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-date-get',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'dateBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-date-get',
			]
		);
		$this->add_responsive_control(
			'dateBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-date-get' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'dateShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-date:hover .ec-post-meta-date-get',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*date end*/

		/*time start*/
		$this->start_controls_section(
            'timeStyling',
            [
                'label' => esc_html__('Time', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'tLabelHeading',
			[
				'label' => esc_html__( 'Label', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
			]
		);
		$this->add_responsive_control(
			'tLabelMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'tLabelPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'tLabelTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label',				
			]
		);
		$this->start_controls_tabs( 'tabstLabel' );
		$this->start_controls_tab(
			'tLabelN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'tLabelColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label' => 'color: {{VALUE}}',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'tLabelBg',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'tLabelBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'tLabelBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'tLabelShadow',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'tLabelTextShadow',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tLabelH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'tLabelColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-label' => 'color: {{VALUE}}',
				],
				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'tLabelBgH',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'tLabelBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'tLabelBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'tLabelShadowH',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-label',				
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'tLabelTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'timeHeading',
			[
				'label' => esc_html__( 'Time', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'timeMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'timePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'timeTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get',				
			]
		);
		$this->start_controls_tabs( 'tabstimeStyle' );
		$this->start_controls_tab(
			'tabtimeN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'timeColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'timeBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'timeBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get',
			]
		);
		$this->add_responsive_control(
			'timeBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'timeShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time .ec-post-meta-time-get',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabtimeHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'timeColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-time-get' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'timeBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-time-get',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'timeBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-time-get',
			]
		);
		$this->add_responsive_control(
			'timeBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-time-get' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'timeShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-time:hover .ec-post-meta-time-get',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*time end*/

		/*taxonomie start*/
		$this->start_controls_section(
            'taxonomieStyling',
            [
                'label' => esc_html__('Taxonomie', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'taLabelHeading',
			[
				'label' => esc_html__( 'Label', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
			]
		);
		$this->add_responsive_control(
			'taLabelMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'taLabelPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'taLabelTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label',				
			]
		);
		$this->start_controls_tabs( 'tabstaLabel' );
		$this->start_controls_tab(
			'taLabelN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'taLabelColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label' => 'color: {{VALUE}}',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'taLabelBg',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'taLabelBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'taLabelBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'taLabelShadow',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'taLabelTextShadow',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'taLabelH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'taLabelColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-label' => 'color: {{VALUE}}',
				],
				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'taLabelBgH',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'taLabelBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'taLabelBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'taLabelShadowH',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-label',				
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'taLabelTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'taxonomieHeading',
			[
				'label' => esc_html__( 'Taxonomie', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'taxonomiesMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'taxonomiesPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'taxonomiesTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie',				
			]
		);
		$this->start_controls_tabs( 'tabstaxonomiesStyle' );
		$this->start_controls_tab(
			'tabtaxonomiesN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'taxonomiesColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'taxonomiesBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'taxonomiesBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie',
			]
		);
		$this->add_responsive_control(
			'taxonomiesBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'taxonomiesShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies .ec-post-meta-taxonomie',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabtaxonomiesHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'taxonomiesColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-taxonomie' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'taxonomiesBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-taxonomie',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'taxonomiesBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-taxonomie',
			]
		);
		$this->add_responsive_control(
			'taxonomiesBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-taxonomie' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'taxonomiesShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-taxonomies:hover .ec-post-meta-taxonomie',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*taxonomie end*/

		/*comment start*/
		$this->start_controls_section(
            'commentStyling',
            [
                'label' => esc_html__('Comment', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'cLabelHeading',
			[
				'label' => esc_html__( 'Label', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
			]
		);
		$this->add_responsive_control(
			'cLabelMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'cLabelPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'cLabelTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label',				
			]
		);
		$this->start_controls_tabs( 'tabscLabel' );
		$this->start_controls_tab(
			'cLabelN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'cLabelColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label' => 'color: {{VALUE}}',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'cLabelBg',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'cLabelBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'cLabelBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'cLabelShadow',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'cLabelTextShadow',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'cLabelH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),					
			]
		);
		$this->add_control(
			'cLabelColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-label' => 'color: {{VALUE}}',
				],
				
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'cLabelBgH',
				'label' => esc_html__( 'Background', 'essential-classy-addons-for-elementor' ),
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-label',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'cLabelBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-label',
			]
		);
		$this->add_responsive_control(
			'cLabelBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'cLabelShadowH',
				'label' => esc_html__( 'Box Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-label',				
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'cLabelTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-label',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'cCountHeading',
			[
				'label' => esc_html__( 'Count', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'commentNumberMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'commentNumberPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'commentNumberTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number',				
			]
		);
		$this->start_controls_tabs( 'tabscommentNumberStyle' );
		$this->start_controls_tab(
			'tabcommentNumberN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'commentNumberColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'commentNumberBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'commentNumberBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number',
			]
		);
		$this->add_responsive_control(
			'commentNumberBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'commentNumberShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-number',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabcommentNumberHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'commentNumberColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-number' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'commentNumberBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-number',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'commentNumberBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-number',
			]
		);
		$this->add_responsive_control(
			'commentNumberBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-number' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'commentNumberShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-number',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->add_control(
			'commentHeading',
			[
				'label' => esc_html__( 'Comment', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'commentTextMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'commentTextPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'commentTextTypo',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get',				
			]
		);
		$this->start_controls_tabs( 'tabscommentTextStyle' );
		$this->start_controls_tab(
			'tabcommentTextN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'commentTextColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'commentTextBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'commentTextBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get',
			]
		);
		$this->add_responsive_control(
			'commentTextBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'commentTextShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment .ec-post-meta-comment-get',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabcommentTextHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'commentTextColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-get' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'commentTextBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-get',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'commentTextBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-get',
			]
		);
		$this->add_responsive_control(
			'commentTextBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-get' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'commentTextShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper .ec-post-meta-comment:hover .ec-post-meta-comment-get',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*comment end*/

		/*box start*/
		$this->start_controls_section(
            'metaBoxStyling',
            [
                'label' => esc_html__('Box', 'essential-classy-addons-for-elementor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_responsive_control(
			'metaBoxPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-post-meta-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->start_controls_tabs( 'tabsmetaBoxStyle' );
		$this->start_controls_tab(
			'tabmetaBoxN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'metaBoxbg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'metaBoxBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper',
			]
		);
		$this->add_responsive_control(
			'metaBoxBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'metaboxShadow',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabmetaBoxHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'metaBoxbgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-post-meta-wrapper:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'metaBoxBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper:hover',
			]
		);
		$this->add_responsive_control(
			'metaBoxBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-post-meta-wrapper:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'metaboxShadowH',
				'selector' => '{{WRAPPER}} .ec-post-meta-wrapper:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		/*box end*/
	}
	
	 protected function render() {
        $settings = $this->get_settings_for_display();
		$metaGetList = !empty($settings["metaGetList"]) ? $settings["metaGetList"] : '';
		$metaLayout = !empty($settings["metaLayout"]) ? $settings["metaLayout"] : '';
		
		$output = '';
		if(!empty($metaGetList)){
			$output .= '<div class="ec-post-meta-wrapper '.esc_attr($metaLayout).'">';
			$i=0;
			foreach($metaGetList as $index => $item) {
				
				$metaText = !empty($item['metaText']) ? $item['metaText'] : '';

				if(!empty($item['metaGet']) && $item['metaGet']=='Author'){
					$output .= '<div class="ec-post-meta-author">';
					$getAuthorInfo = get_post_field( 'post_author' );
					
					$metaGetAuthorLink = !empty($item['metaGetAuthorLink']) ? $item['metaGetAuthorLink'] : 'no';
					$metaGetAuthorAvatar = !empty($item['metaGetAuthorAvatar']) ? $item['metaGetAuthorAvatar'] : 'no';
					$metaGetAuthorName = !empty($item['metaGetAuthorName']) ? $item['metaGetAuthorName'] : 'no';

					if(!empty($metaGetAuthorLink) && $metaGetAuthorLink == 'yes'){						
						$output .= '<a href="'.esc_url(get_author_posts_url($getAuthorInfo)).'">';
					}
						if(!empty($metaText)){
							$output .= '<span class="ec-post-meta-label">'.esc_html($metaText).'</span>';
						}
						
						if(!empty($metaGetAuthorAvatar) && $metaGetAuthorAvatar == 'yes'){		
							$output .= get_avatar( $getAuthorInfo,'full');
						}

						if(!empty($metaGetAuthorName) && $metaGetAuthorName == 'yes'){
							$output .= '<span class="ec-post-meta-authorname">'.esc_html(get_the_author_meta('display_name',$getAuthorInfo)).'</span>';
						}

					if(!empty($metaGetAuthorLink) && $metaGetAuthorLink == 'yes'){
						$output .=  '</a>';
					}
					$output .= '</div>';
				}

				if(!empty($item['metaGet']) && $item['metaGet']=='Date'){
					$output .= '<div class="ec-post-meta-date">';
					$dateLastUpdate = !empty($item['dateLastUpdate']) ? $item['dateLastUpdate'] : 'no';

					if(!empty($metaText)){
						$output .= '<span class="ec-post-meta-label">'.esc_html($metaText).'</span>';
					}

					if(!empty($dateLastUpdate) && $dateLastUpdate == 'yes'){
						$output .= '<span class="ec-post-meta-date-get">'.esc_html(get_the_modified_time(get_option('date_format'))).'</span>';
					}else{
						$output .= '<span class="ec-post-meta-date-get">'.esc_html(apply_filters('the_date', get_the_date(''), get_option('date_format'), '', '')).'</span>';
					}
					$output .= '</div>';
				}

				if(!empty($item['metaGet']) && $item['metaGet']=='Time'){
					$output .= '<div class="ec-post-meta-time">';
					if(!empty($metaText)){
						$output .= '<span class="ec-post-meta-label">'.esc_html($metaText).'</span>';
					}

					$timeLastUpdate = !empty($item['timeLastUpdate']) ? $item['timeLastUpdate'] : 'no';
					if(!empty($timeLastUpdate) && $timeLastUpdate == 'yes'){		
						$output .= '<span class="ec-post-meta-time-get">'.esc_html(get_the_modified_time()).'</span>';
					}else{
						$output .= '<span class="ec-post-meta-time-get">'.esc_html(get_the_time('')).'</span>';
					}

					$output .= '</div>';
				}

				if(!empty($item['metaGet']) && $item['metaGet']=='Taxonomies'){
					$output .= '<div class="ec-post-meta-taxonomies">';
					if(!empty($metaText)){
						$output .= '<span class="ec-post-meta-label">'.esc_html($metaText).'</span>';
					}

					$metaGetTaxonomy = !empty($item['metaGetTaxonomy']) ? $item['metaGetTaxonomy'] : '';
					$metaGetTaxonomyLimit = !empty($item['metaGetTaxonomyLimit']) ? $item['metaGetTaxonomyLimit'] : 2;
					$getData = wp_get_post_terms( get_the_ID(),$metaGetTaxonomy);

					if(!empty($metaLayout) && $metaLayout == 'ecvertical'){
						$output .= '<div class="ec-post-meta-taxonomie-wrap">';
					}

					$j = 1;
					foreach ($getData as $data){
						if($metaGetTaxonomyLimit >= $j){
							$output .='<a class="ec-post-meta-taxonomie" href="'.esc_url(get_term_link($data->term_id)).'">';
							$output .=esc_html($data->name);
							$output .= '</a>';							
							$j++;
						}
												
					}
					if(!empty($metaLayout) && $metaLayout == 'ecvertical'){
						$output .= '</div>';
					}

					$output .= '</div>';
				}

				if(!empty($item['metaGet']) && $item['metaGet']=='Comment'){
					$output .= '<div class="ec-post-meta-comment">';
					if(!empty($metaText)){
						$output .= '<span class="ec-post-meta-label">'.esc_html($metaText).'</span>';
					}

					$getCommentNumber = get_comments_number();
					$metaGetc1 = !empty($item['metaGetc1']) ? $item['metaGetc1'] : 'No Comments';
					$metaGetc2 = !empty($item['metaGetc2']) ? $item['metaGetc2'] : 'Comment';
					$metaGetc3 = !empty($item['metaGetc3']) ? $item['metaGetc3'] : 'Comments';

					if ( comments_open() ) {
						$commentInfo =$metaGetc1;
						if ( $getCommentNumber == 1 ) {
							$commentInfo = '<span class="ec-post-meta-comment-number">'.$getCommentNumber.'</span>'.$metaGetc2;
						} elseif ( $getCommentNumber > 1 ) {
							$commentInfo = '<span class="ec-post-meta-comment-number">'.$getCommentNumber.'</span>'.$metaGetc3;
						}

						$output .= '<span class="ec-post-meta-comment-get">'.$commentInfo.'</span>';
					}
					$output .= '</div>';
				}
				$i++;
			}
			$output .= '</div>';
		}

		echo wp_kses_normalize_entities($output);
	}
}