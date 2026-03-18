<?php
namespace EcafeAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Text_Stroke;

use EcafeAddons\EcafeElementLoad;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ecafe_InfounFold extends Widget_Base {
		
	public function get_name() {
		return 'ecafe-infounfold';
	}

    public function get_title() {
        return esc_html__('Info Unfold Card', 'essential-classy-addons-for-elementor');
    }

    public function get_icon() {
        return 'ecafe-ele-back-icon ecafe-infounfold-icon';
    }

    public function get_categories() {
        return array('essential');
    }
	
	public function get_script_depends() {
		return [ 'ecafe-infounfold' ];
    }
	public function get_keywords() {
		return [ 'unfold','info unfold','card','cards','card unfold' ];
	}
	public function get_custom_help_url() {
		return 'https://store.kapasias.com/helpdesk/';
	}
	public function has_widget_inner_wrapper(): bool {
		return false;
	}
    protected function register_controls() {
		
		$this->start_controls_section(
			'frontSection',
			[
				'label' => esc_html__( 'Front', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'feTitle',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Front Title', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'feTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'feTitleSeprator',
			[
				'label'     => esc_html__( 'Seprator', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->add_control(
			'fecontent',
			[
				'label' => esc_html__( 'Content', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'editor',
				'options' => [
					'editor'  => esc_html__( 'Editor', 'essential-classy-addons-for-elementor' ),					
					'lists' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_control(
			'feDesc',
			[
				'label' => esc_html__( 'Description', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter your Description', 'essential-classy-addons-for-elementor' ),
				'dynamic' => ['active' => true,],
				'condition' => [
					'fecontent' => 'editor',
				],
			]
		);
		$this->add_control(
			'felistsDots',
			[
				'label' => esc_html__( 'Dot Style', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'  => esc_html__( 'None', 'essential-classy-addons-for-elementor' ),
					'circle'  => esc_html__( 'Circle', 'essential-classy-addons-for-elementor' ),
					'disc'  => esc_html__( 'Disc', 'essential-classy-addons-for-elementor' ),
					'armenian'  => esc_html__( 'Armenian', 'essential-classy-addons-for-elementor' ),
					'cjk-ideographic'  => esc_html__( 'Cjk Ideographic', 'essential-classy-addons-for-elementor' ),
					'decimal'  => esc_html__( 'Decimal', 'essential-classy-addons-for-elementor' ),
					'decimal-leading-zero'  => esc_html__( 'Decimal Leading Zero', 'essential-classy-addons-for-elementor' ),
					'georgian'  => esc_html__( 'Georgian', 'essential-classy-addons-for-elementor' ),
					'hebrew'  => esc_html__( 'Hebrew', 'essential-classy-addons-for-elementor' ),
					'hiragana'  => esc_html__( 'Hiragana', 'essential-classy-addons-for-elementor' ),
					'hiragana-iroha'  => esc_html__( 'Hiragana Iroha', 'essential-classy-addons-for-elementor' ),
					'katakana'  => esc_html__( 'Katakana', 'essential-classy-addons-for-elementor' ),
					'katakana-iroha'  => esc_html__( 'Katakana Iroha', 'essential-classy-addons-for-elementor' ),
					'lower-alpha'  => esc_html__( 'Lower Alpha', 'essential-classy-addons-for-elementor' ),
					'lower-greek'  => esc_html__( 'Lower Greek', 'essential-classy-addons-for-elementor' ),
					'lower-latin'  => esc_html__( 'Lower Latin', 'essential-classy-addons-for-elementor' ),
					'lower-roman'  => esc_html__( 'Lower Roman', 'essential-classy-addons-for-elementor' ),
					'upper-alpha'  => esc_html__( 'Upper Alpha', 'essential-classy-addons-for-elementor' ),
					'upper-greek'  => esc_html__( 'Upper Greek', 'essential-classy-addons-for-elementor' ),
					'upper-latin'  => esc_html__( 'Upper Latin', 'essential-classy-addons-for-elementor' ),
					'upper-roman'  => esc_html__( 'Upper Roman', 'essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc-lists' => 'list-style : {{VALUE}};',
				],
				'condition' => [
					'fecontent' => 'lists',
				],
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'felistsText',
			[
				'label' => esc_html__( 'Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'EC', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'felistsGet',
			[
				'label' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),				
				'default' => [
					[						
						'felistsText' => 'First',						
					],
					[						
						'felistsText' => 'Second',
					],
					[						
						'felistsText' => 'Third',
					],
				],
				'title_field' => '{{{ felistsText }}}',
				'condition' => [
					'fecontent' => 'lists',
				],
			]
		);
		$this->add_control(
			'feButtonText',
			[
				'label' => esc_html__( 'Button Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Read More...', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Button Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'backLeftSection',
			[
				'label' => esc_html__( 'Back Left', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'beLeftTitle',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Left Title', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beLeftTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'beLeftTitleSeprator',
			[
				'label'     => esc_html__( 'Seprator', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->add_control(
			'beLeftcontent',
			[
				'label' => esc_html__( 'Content', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'editor',
				'options' => [
					'editor'  => esc_html__( 'Editor', 'essential-classy-addons-for-elementor' ),					
					'lists' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_control(
			'beLeftDesc',
			[
				'label' => esc_html__( 'Description', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter your Description', 'essential-classy-addons-for-elementor' ),
				'dynamic' => ['active' => true,],
				'condition' => [
					'beLeftcontent' => 'editor',
				],
			]
		);
		$this->add_control(
			'beLeftlistsDots',
			[
				'label' => esc_html__( 'Dot Style', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'  => esc_html__( 'None', 'essential-classy-addons-for-elementor' ),
					'circle'  => esc_html__( 'Circle', 'essential-classy-addons-for-elementor' ),
					'disc'  => esc_html__( 'Disc', 'essential-classy-addons-for-elementor' ),
					'armenian'  => esc_html__( 'Armenian', 'essential-classy-addons-for-elementor' ),
					'cjk-ideographic'  => esc_html__( 'Cjk Ideographic', 'essential-classy-addons-for-elementor' ),
					'decimal'  => esc_html__( 'Decimal', 'essential-classy-addons-for-elementor' ),
					'decimal-leading-zero'  => esc_html__( 'Decimal Leading Zero', 'essential-classy-addons-for-elementor' ),
					'georgian'  => esc_html__( 'Georgian', 'essential-classy-addons-for-elementor' ),
					'hebrew'  => esc_html__( 'Hebrew', 'essential-classy-addons-for-elementor' ),
					'hiragana'  => esc_html__( 'Hiragana', 'essential-classy-addons-for-elementor' ),
					'hiragana-iroha'  => esc_html__( 'Hiragana Iroha', 'essential-classy-addons-for-elementor' ),
					'katakana'  => esc_html__( 'Katakana', 'essential-classy-addons-for-elementor' ),
					'katakana-iroha'  => esc_html__( 'Katakana Iroha', 'essential-classy-addons-for-elementor' ),
					'lower-alpha'  => esc_html__( 'Lower Alpha', 'essential-classy-addons-for-elementor' ),
					'lower-greek'  => esc_html__( 'Lower Greek', 'essential-classy-addons-for-elementor' ),
					'lower-latin'  => esc_html__( 'Lower Latin', 'essential-classy-addons-for-elementor' ),
					'lower-roman'  => esc_html__( 'Lower Roman', 'essential-classy-addons-for-elementor' ),
					'upper-alpha'  => esc_html__( 'Upper Alpha', 'essential-classy-addons-for-elementor' ),
					'upper-greek'  => esc_html__( 'Upper Greek', 'essential-classy-addons-for-elementor' ),
					'upper-latin'  => esc_html__( 'Upper Latin', 'essential-classy-addons-for-elementor' ),
					'upper-roman'  => esc_html__( 'Upper Roman', 'essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'list-style : {{VALUE}};',
				],
				'condition' => [
					'beLeftcontent' => 'lists',
				],
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'beLeftlistsText',
			[
				'label' => esc_html__( 'Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'EC', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beLeftlistsGet',
			[
				'label' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),				
				'default' => [
					[						
						'beLeftlistsText' => 'First',						
					],
					[						
						'beLeftlistsText' => 'Second',
					],
					[						
						'beLeftlistsText' => 'Third',
					],
				],
				'title_field' => '{{{ beLeftlistsText }}}',
				'condition' => [
					'beLeftcontent' => 'lists',
				],
			]
		);
		$this->add_control(
			'beLeftButtonText',
			[
				'label' => esc_html__( 'Button Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Click Here', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beLeftButtonLink',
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
			'beLeftButtonLinkBox',
			[
				'label'     => esc_html__( 'Box Link', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'backCenterSection',
			[
				'label' => esc_html__( 'Back Center', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'beCenterTitle',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Center Title', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beCenterTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'beCenterTitleSeprator',
			[
				'label'     => esc_html__( 'Seprator', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->add_control(
			'beCentercontent',
			[
				'label' => esc_html__( 'Content', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'editor',
				'options' => [
					'editor'  => esc_html__( 'Editor', 'essential-classy-addons-for-elementor' ),					
					'lists' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_control(
			'beCenterDesc',
			[
				'label' => esc_html__( 'Description', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter your Description', 'essential-classy-addons-for-elementor' ),
				'dynamic' => ['active' => true,],
				'condition' => [
					'beCentercontent' => 'editor',
				],
			]
		);
		$this->add_control(
			'beCenterlistsDots',
			[
				'label' => esc_html__( 'Dot Style', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'  => esc_html__( 'None', 'essential-classy-addons-for-elementor' ),
					'circle'  => esc_html__( 'Circle', 'essential-classy-addons-for-elementor' ),
					'disc'  => esc_html__( 'Disc', 'essential-classy-addons-for-elementor' ),
					'armenian'  => esc_html__( 'Armenian', 'essential-classy-addons-for-elementor' ),
					'cjk-ideographic'  => esc_html__( 'Cjk Ideographic', 'essential-classy-addons-for-elementor' ),
					'decimal'  => esc_html__( 'Decimal', 'essential-classy-addons-for-elementor' ),
					'decimal-leading-zero'  => esc_html__( 'Decimal Leading Zero', 'essential-classy-addons-for-elementor' ),
					'georgian'  => esc_html__( 'Georgian', 'essential-classy-addons-for-elementor' ),
					'hebrew'  => esc_html__( 'Hebrew', 'essential-classy-addons-for-elementor' ),
					'hiragana'  => esc_html__( 'Hiragana', 'essential-classy-addons-for-elementor' ),
					'hiragana-iroha'  => esc_html__( 'Hiragana Iroha', 'essential-classy-addons-for-elementor' ),
					'katakana'  => esc_html__( 'Katakana', 'essential-classy-addons-for-elementor' ),
					'katakana-iroha'  => esc_html__( 'Katakana Iroha', 'essential-classy-addons-for-elementor' ),
					'lower-alpha'  => esc_html__( 'Lower Alpha', 'essential-classy-addons-for-elementor' ),
					'lower-greek'  => esc_html__( 'Lower Greek', 'essential-classy-addons-for-elementor' ),
					'lower-latin'  => esc_html__( 'Lower Latin', 'essential-classy-addons-for-elementor' ),
					'lower-roman'  => esc_html__( 'Lower Roman', 'essential-classy-addons-for-elementor' ),
					'upper-alpha'  => esc_html__( 'Upper Alpha', 'essential-classy-addons-for-elementor' ),
					'upper-greek'  => esc_html__( 'Upper Greek', 'essential-classy-addons-for-elementor' ),
					'upper-latin'  => esc_html__( 'Upper Latin', 'essential-classy-addons-for-elementor' ),
					'upper-roman'  => esc_html__( 'Upper Roman', 'essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc-lists' => 'list-style : {{VALUE}};',
				],
				'condition' => [
					'beCentercontent' => 'lists',
				],
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'beCenterlistsText',
			[
				'label' => esc_html__( 'Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'EC', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beCenterlistsGet',
			[
				'label' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),				
				'default' => [
					[						
						'beCenterlistsText' => 'First',						
					],
					[						
						'beCenterlistsText' => 'Second',
					],
					[						
						'beCenterlistsText' => 'Third',
					],
				],
				'title_field' => '{{{ beCenterlistsText }}}',
				'condition' => [
					'beCentercontent' => 'lists',
				],
			]
		);
		$this->add_control(
			'beCenterButtonText',
			[
				'label' => esc_html__( 'Button Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Click Here', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beCenterButtonLink',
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
			'beCenterButtonLinkBox',
			[
				'label'     => esc_html__( 'Box Link', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'BackRightSection',
			[
				'label' => esc_html__( 'Back Right', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'beRightTitle',
			[
				'label' => esc_html__( 'Title', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Right Title', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Title', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beRightTitleTag',
			[
				'label' => esc_html__( 'Title Tag', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => \EcafeHelper::getHtmlTag(),
			]
		);
		$this->add_control(
			'beRightTitleSeprator',
			[
				'label'     => esc_html__( 'Seprator', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->add_control(
			'beRightcontent',
			[
				'label' => esc_html__( 'Content', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'editor',
				'options' => [
					'editor'  => esc_html__( 'Editor', 'essential-classy-addons-for-elementor' ),					
					'lists' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				],
			]
		);
		$this->add_control(
			'beRightDesc',
			[
				'label' => esc_html__( 'Description', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter your Description', 'essential-classy-addons-for-elementor' ),
				'dynamic' => ['active' => true,],
				'condition' => [
					'beRightcontent' => 'editor',
				],
			]
		);
		$this->add_control(
			'beRightlistsDots',
			[
				'label' => esc_html__( 'Dot Style', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'  => esc_html__( 'None', 'essential-classy-addons-for-elementor' ),
					'circle'  => esc_html__( 'Circle', 'essential-classy-addons-for-elementor' ),
					'disc'  => esc_html__( 'Disc', 'essential-classy-addons-for-elementor' ),
					'armenian'  => esc_html__( 'Armenian', 'essential-classy-addons-for-elementor' ),
					'cjk-ideographic'  => esc_html__( 'Cjk Ideographic', 'essential-classy-addons-for-elementor' ),
					'decimal'  => esc_html__( 'Decimal', 'essential-classy-addons-for-elementor' ),
					'decimal-leading-zero'  => esc_html__( 'Decimal Leading Zero', 'essential-classy-addons-for-elementor' ),
					'georgian'  => esc_html__( 'Georgian', 'essential-classy-addons-for-elementor' ),
					'hebrew'  => esc_html__( 'Hebrew', 'essential-classy-addons-for-elementor' ),
					'hiragana'  => esc_html__( 'Hiragana', 'essential-classy-addons-for-elementor' ),
					'hiragana-iroha'  => esc_html__( 'Hiragana Iroha', 'essential-classy-addons-for-elementor' ),
					'katakana'  => esc_html__( 'Katakana', 'essential-classy-addons-for-elementor' ),
					'katakana-iroha'  => esc_html__( 'Katakana Iroha', 'essential-classy-addons-for-elementor' ),
					'lower-alpha'  => esc_html__( 'Lower Alpha', 'essential-classy-addons-for-elementor' ),
					'lower-greek'  => esc_html__( 'Lower Greek', 'essential-classy-addons-for-elementor' ),
					'lower-latin'  => esc_html__( 'Lower Latin', 'essential-classy-addons-for-elementor' ),
					'lower-roman'  => esc_html__( 'Lower Roman', 'essential-classy-addons-for-elementor' ),
					'upper-alpha'  => esc_html__( 'Upper Alpha', 'essential-classy-addons-for-elementor' ),
					'upper-greek'  => esc_html__( 'Upper Greek', 'essential-classy-addons-for-elementor' ),
					'upper-latin'  => esc_html__( 'Upper Latin', 'essential-classy-addons-for-elementor' ),
					'upper-roman'  => esc_html__( 'Upper Roman', 'essential-classy-addons-for-elementor' ),
				],
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc-lists' => 'list-style : {{VALUE}};',
				],
				'condition' => [
					'beRightcontent' => 'lists',
				],
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'beRightlistsText',
			[
				'label' => esc_html__( 'Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'EC', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beRightlistsGet',
			[
				'label' => esc_html__( 'Lists', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),				
				'default' => [
					[						
						'beRightlistsText' => 'First',						
					],
					[						
						'beRightlistsText' => 'Second',
					],
					[						
						'beRightlistsText' => 'Third',
					],
				],
				'title_field' => '{{{ beRightlistsText }}}',
				'condition' => [
					'beRightcontent' => 'lists',
				],
			]
		);
		$this->add_control(
			'beRightButtonText',
			[
				'label' => esc_html__( 'Button Text', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXT,
				'dynamic' => ['active' => true,],
				'default' => esc_html__( 'Click Here', 'essential-classy-addons-for-elementor' ),
				'placeholder' => esc_html__( 'Enter Text', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'beRightButtonLink',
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
			'beRightButtonLinkBox',
			[
				'label'     => esc_html__( 'Box Link', 'essential-classy-addons-for-elementor' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Enable', 'essential-classy-addons-for-elementor' ),
				'label_off'    => esc_html__( 'Disable', 'essential-classy-addons-for-elementor' ),
				'default' => 'no',
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'generalSection',
			[
				'label' => esc_html__( 'General option', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_responsive_control(
			'iuHeight',		
			[		
				'label' => esc_html__( 'Height', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
				'size_units' => [ 'px','%'],		
				'range' => [		
					'px' => [		
						'min' => 1,		
						'max' => 800,
					],
					'%' => [		
						'min' => 1,		
						'max' => 100,
						'step' => 1,
					],
				],
				'selectors' => [		
					'{{WRAPPER}} .ec-info-unfold-left,{{WRAPPER}}  .ec-info-unfold-center,{{WRAPPER}}  .ec-info-unfold-right' => 'height:{{SIZE}}{{UNIT}};',
				],		
			]		
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'iuBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-front,{{WRAPPER}} .ec-info-unfold-back,{{WRAPPER}} .ec-info-unfold-left,{{WRAPPER}} .ec-info-unfold-center,{{WRAPPER}} .ec-info-unfold-right',
			]
		);
		$this->add_responsive_control(
			'iuPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'VerticalAlign',
			[
				'label' => esc_html__( 'Vertical Alignment', 'essential-classy-addons-for-elementor' ),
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
				'default' => 'center',				
				'selectors' => [
                    '{{WRAPPER}} .ec-info-unfold-content' => 'align-items:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'horizontalAlign',
			[
				'label' => esc_html__( 'Horizontal Alignment', 'essential-classy-addons-for-elementor' ),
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
				'default' => 'center',
				'selectors' => [
                    '{{WRAPPER}} .ec-info-unfold-content' => 'justify-content:{{VALUE}};',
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
				'raw' => '<a href="https://ecaddons.com/elements/info-unfold-card-elementor/"  target="_blank" rel="noopener noreferrer">Demo</a>',
				'content_classes' => 'ec-description-note',				
			]
		);
		$this->end_controls_section();
		/*help end*/

		$this->start_controls_section(
			'gTitlesection',
			[
				'label' => esc_html__( 'Title General', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'gtitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'gtitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'gtitleTypo',
				'selector' => '{{WRAPPER}} .ec-iu-title',				
			]
		);
		$this->start_controls_tabs( 'tabsgTitletyle' );
		$this->start_controls_tab(
			'tabgTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'gtitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gtitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'gtitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-title',
			]
		);
		$this->add_responsive_control(
			'gtitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'gtitleShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'gtitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'gtitleTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-title',
			]
		);
		$this->add_control(
			'gtitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'gtitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabgTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'gtitleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gtitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'gtitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title',
			]
		);
		$this->add_responsive_control(
			'gtitleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'gtitleShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'gtitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'gtitleTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
				{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title',
			]
		);
		$this->add_control(
			'gtitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'gtitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-title,
					{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'gSepsection',
			[
				'label' => esc_html__( 'Seprator General', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'gSepBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-hr',
			]
		);
		$this->add_responsive_control(
			'gSepBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-hr' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_responsive_control(
			'gSepWidth',		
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
				  '{{WRAPPER}} .ec-iu-hr' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->add_responsive_control(
			'gSepHWidth',		
			[		
				'label' => esc_html__( 'Hover Width', 'essential-classy-addons-for-elementor' ),		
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
				  '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-hr,
				  {{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-hr,
				  {{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-hr,
				  {{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-hr' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'gDescsection',
			[
				'label' => esc_html__( 'Description General', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'gdTextAlign',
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
                    '{{WRAPPER}} .ec-iu-desc' => 'text-align:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'gdescPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'gdescMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'gdescTypo',
				'selector' => '{{WRAPPER}} .ec-iu-desc,{{WRAPPER}} .ec-iu-desc p',				
			]
		);
		$this->start_controls_tabs( 'tabsgDesctyle' );
		$this->start_controls_tab(
			'tabgDescNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'gdescColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc,{{WRAPPER}} .ec-iu-desc p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gdescBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'gdescBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-desc',
			]
		);
		$this->add_responsive_control(
			'gdescBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'gdescShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'gdescTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'gdescTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-desc',
			]
		);
		$this->add_control(
			'gdescTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'gdescTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabgDescHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'gdescColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc p,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc p,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gdescBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'gdescBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc',
			]
		);
		$this->add_responsive_control(
			'gdescBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'gdescShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'gdescTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'gdescTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc',
			]
		);
		$this->add_control(
			'gdescTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'gdescTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-left:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-desc,{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'gListssection',
			[
				'label' => esc_html__( 'Lists General', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'glistMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc-lists li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'glistTypo',
				'selector' => '{{WRAPPER}} .ec-iu-desc-lists li',
			]
		);
		$this->start_controls_tabs( 'tabsglistStyle' );
		$this->start_controls_tab(
			'tabglistN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'glistColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc-lists li' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabglistH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'glistColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-desc-lists li:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'gButtonsection',
			[
				'label' => esc_html__( 'Button General', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'gbuttonPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'gbuttonMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'gbuttonTypo',
				'selector' => '{{WRAPPER}} .ec-iu-button',				
			]
		);
		$this->start_controls_tabs( 'tabsgButtonStyle' );
		$this->start_controls_tab(
			'tabgButtonN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'gbuttonColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gbuttonBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-button',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'gbuttonBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-button',
			]
		);
		$this->add_responsive_control(
			'gbuttonBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'gbuttonShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-button',
			]
		);
		$this->add_control(
			'gbuttonTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'gbuttonTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabgButtonHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'gbuttonColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'gbuttonBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-button:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'gbuttonBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-button:hover',
			]
		);
		$this->add_responsive_control(
			'gbuttonBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'gbuttonShadowH',
				'selector' => '{{WRAPPER}} .ec-iu-button:hover',
			]
		);
		$this->add_control(
			'gbuttonTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'gbuttonTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-button:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'closeButtonsection',
			[
				'label' => esc_html__( 'Close Button', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'cbSize',		
			[		
				'label' => esc_html__( 'Size', 'essential-classy-addons-for-elementor' ),		
				'type' => Controls_Manager::SLIDER,		
			  'size_units' => [ 'px','%'],		
			  'range' => [		
				  'px' => [		
					  'min' => 1,		
					  'max' => 150,
				  ],
				  '%' => [		
					  'min' => 1,		
					  'max' => 100,
					  'step' => 1,
				  ],
			  ],
			  'selectors' => [		
				  '{{WRAPPER}} .ec-info-unfold-close' => 'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}};font-size : calc({{SIZE}}{{UNIT}} - 15{{UNIT}});',
			  ],		
			]		
		);
		$this->start_controls_tabs( 'tabsCBStyle' );
		$this->start_controls_tab(
			'tabCbN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'cbColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-close' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'cbBg',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-close',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'cbBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-close',
			]
		);
		$this->add_responsive_control(
			'cbBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-close' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'cbShadow',
				'selector' => '{{WRAPPER}} .ec-info-unfold-close',
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabCbH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'cbColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-close:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'cbBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-close:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'cbBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-close:hover',
			]
		);
		$this->add_responsive_control(
			'cbBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-close:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'cbShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-close:hover',
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'frontTitlesection',
			[
				'label' => esc_html__( 'Front Title', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'ftitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'ftitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'ftitleTypo',
				'selector' => '{{WRAPPER}} .ec-iu-f-title',				
			]
		);
		$this->start_controls_tabs( 'tabsfTitletyle' );
		$this->start_controls_tab(
			'tabfTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'ftitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ftitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-f-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ftitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-f-title',
			]
		);
		$this->add_responsive_control(
			'ftitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-f-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ftitleShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-f-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'ftitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-f-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'ftitleTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-f-title',
			]
		);
		$this->add_control(
			'ftitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'ftitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabfTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'ftitleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'ftitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'ftitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title',
			]
		);
		$this->add_responsive_control(
			'ftitleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'ftitleShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'ftitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'ftitleTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title',
			]
		);
		$this->add_control(
			'ftitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'ftitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'frontSepratorsection',
			[
				'label' => esc_html__( 'Front Seprator', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'feTitleSeprator' => 'yes',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'fSepBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-front-hr-wrap',
			]
		);
		$this->add_responsive_control(
			'fSepBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-front-hr-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_responsive_control(
			'fSepWidth',		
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
				  '{{WRAPPER}} .ec-iu-front-hr-wrap' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->add_responsive_control(
			'fSepHWidth',		
			[		
				'label' => esc_html__( 'Hover Width', 'essential-classy-addons-for-elementor' ),		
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
				  '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-hr' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'frontDescsection',
			[
				'label' => esc_html__( 'Front Description', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'fecontent' => 'editor',
				],
			]
		);
		$this->add_responsive_control(
			'fdTextAlign',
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
                    '{{WRAPPER}} .ec-iu-f-desc' => 'text-align:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'fdescPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'fdescMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'fdescTypo',
				'selector' => '{{WRAPPER}} .ec-iu-f-desc,{{WRAPPER}} .ec-iu-f-desc p',				
			]
		);
		$this->start_controls_tabs( 'tabsfDesctyle' );
		$this->start_controls_tab(
			'tabfDescNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'fdescColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc,{{WRAPPER}} .ec-iu-f-desc p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'fdescBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-f-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'fdescBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-f-desc',
			]
		);
		$this->add_responsive_control(
			'fdescBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-f-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'fdescShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-f-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'fdescTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-f-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'fdescTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-f-desc',
			]
		);
		$this->add_control(
			'fdescTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'fdescTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabfDescHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'fdescColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc,{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc p' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'fdescBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'fdescBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc',
			]
		);
		$this->add_responsive_control(
			'fdescBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'fdescShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'fdescTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'fdescTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc',
			]
		);
		$this->add_control(
			'fdescTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'fdescTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-front:hover .ec-iu-f-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'frontListssection',
			[
				'label' => esc_html__( 'Front Lists', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'fecontent' => 'lists',
				],
			]
		);
		$this->add_responsive_control(
			'flistMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc-lists li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'flistTypo',
				'selector' => '{{WRAPPER}} .ec-iu-f-desc-lists li',
			]
		);
		$this->start_controls_tabs( 'tabsflistStyle' );
		$this->start_controls_tab(
			'tabflistN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'flistColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc-lists li' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabflistH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'flistColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-desc-lists li:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'frontButtonsection',
			[
				'label' => esc_html__( 'Front Button', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'fbuttonPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'fbuttonMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'fbuttonTypo',
				'selector' => '{{WRAPPER}} .ec-iu-f-button',				
			]
		);
		$this->start_controls_tabs( 'tabsfButtonStyle' );
		$this->start_controls_tab(
			'tabfButtonN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'fbuttonColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'fbuttonBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-f-button',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'fbuttonBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-f-button',
			]
		);
		$this->add_responsive_control(
			'fbuttonBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-f-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'fbuttonShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-f-button',
			]
		);
		$this->add_control(
			'fbuttonTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'fbuttonTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabfButtonHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'fbuttonColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'fbuttonBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-f-button:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'fbuttonBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-f-button:hover',
			]
		);
		$this->add_responsive_control(
			'fbuttonBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-f-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'fbuttonShadowH',
				'selector' => '{{WRAPPER}} .ec-iu-f-button:hover',
			]
		);
		$this->add_control(
			'fbuttonTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'fbuttonTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-f-button:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bLTitlesection',
			[
				'label' => esc_html__( 'Back Left Title', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'bltitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'bltitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bltitleTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-title',				
			]
		);
		$this->start_controls_tabs( 'tabsbfTitletyle' );
		$this->start_controls_tab(
			'tabblTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bltitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bltitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-left-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bltitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-left-title',
			]
		);
		$this->add_responsive_control(
			'bltitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-left-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bltitleShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bltitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-left-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bltitleTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-title',
			]
		);
		$this->add_control(
			'bltitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bltitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabblTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bltitleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bltitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bltitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title',
			]
		);
		$this->add_responsive_control(
			'bltitleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bltitleShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bltitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bltitleTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title',
			]
		);
		$this->add_control(
			'bltitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bltitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bLSepsection',
			[
				'label' => esc_html__( 'Back Left Seprator', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beLeftTitleSeprator' => 'yes',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'blSepBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-back-left-hr-wrap',
			]
		);
		$this->add_responsive_control(
			'blSepBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-back-left-hr-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_responsive_control(
			'blSepWidth',		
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
				  '{{WRAPPER}} .ec-iu-back-left-hr-wrap' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->add_responsive_control(
			'blSepHWidth',		
			[		
				'label' => esc_html__( 'Hover Width', 'essential-classy-addons-for-elementor' ),		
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
				  '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-hr' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'bLDescsection',
			[
				'label' => esc_html__( 'Back Left Description', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beLeftcontent' => 'editor',
				],
			]
		);
		$this->add_responsive_control(
			'bldTextAlign',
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
                    '{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'text-align:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'bldescPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'bldescMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bldescTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-desc-lists,{{WRAPPER}} .ec-iu-b-left-desc-lists p',				
			]
		);
		$this->start_controls_tabs( 'tabsblDesctyle' );
		$this->start_controls_tab(
			'tabblDescNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bldescColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bldescBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bldescBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_responsive_control(
			'bldescBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bldescShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bldescTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bldescTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_control(
			'bldescTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bldescTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabblDescHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bldescColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bldescBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bldescBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_responsive_control(
			'bldescBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bldescShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bldescTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bldescTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists',
			]
		);
		$this->add_control(
			'bldescTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bldescTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-back:hover .ec-iu-b-left-desc-lists' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bLListssection',
			[
				'label' => esc_html__( 'Back Left Lists', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beLeftcontent' => 'lists',
				],
			]
		);
		$this->add_responsive_control(
			'bllistMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bllistTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-desc-lists li',
			]
		);
		$this->start_controls_tabs( 'tabsbllistStyle' );
		$this->start_controls_tab(
			'tabbllistN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bllistColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists li' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbllistH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bllistColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-desc-lists li:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bLButtonsection',
			[
				'label' => esc_html__( 'Back Left Button', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'blbuttonPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'blbuttonMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'blbuttonTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-button',				
			]
		);
		$this->start_controls_tabs( 'tabsblButtonStyle' );
		$this->start_controls_tab(
			'tabblButtonN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'blbuttonColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'blbuttonBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-left-button',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'blbuttonBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-left-button',
			]
		);
		$this->add_responsive_control(
			'blbuttonBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'blbuttonShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-button',
			]
		);
		$this->add_control(
			'blbuttonTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'blbuttonTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabblButtonHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'blbuttonColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'blbuttonBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-left-button',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'blbuttonBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-left-button',
			]
		);
		$this->add_responsive_control(
			'blbuttonBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'blbuttonShadowH',
				'selector' => '{{WRAPPER}} .ec-iu-b-left-button',
			]
		);
		$this->add_control(
			'blbuttonTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'blbuttonTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-left-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bCTitlesection',
			[
				'label' => esc_html__( 'Back Center Title', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'bctitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'bctitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bctitleTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-title',				
			]
		);
		$this->start_controls_tabs( 'tabsbcTitletyle' );
		$this->start_controls_tab(
			'tabbcTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bctitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bctitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-center-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bctitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-center-title',
			]
		);
		$this->add_responsive_control(
			'bctitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-center-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bctitleShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bctitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-center-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bctitleTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-title',
			]
		);
		$this->add_control(
			'bctitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bctitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbcTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bctitleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bctitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bctitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title',
			]
		);
		$this->add_responsive_control(
			'bctitleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bctitleShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bctitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bctitleTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title',
			]
		);
		$this->add_control(
			'bctitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bctitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bCSepsection',
			[
				'label' => esc_html__( 'Back Center Seprator', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beCenterTitleSeprator' => 'yes',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bcSepBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-back-center-hr-wrap',
			]
		);
		$this->add_responsive_control(
			'bcSepBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-back-center-hr-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_responsive_control(
			'bcSepWidth',		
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
				  '{{WRAPPER}} .ec-iu-back-center-hr-wrap' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->add_responsive_control(
			'bcSepHWidth',		
			[		
				'label' => esc_html__( 'Hover Width', 'essential-classy-addons-for-elementor' ),		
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
				  '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-hr' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'bCDescsection',
			[
				'label' => esc_html__( 'Back Center Description', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beCentercontent' => 'editor',
				],
			]
		);
		$this->add_responsive_control(
			'bcdTextAlign',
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
                    '{{WRAPPER}} .ec-iu-b-center-desc' => 'text-align:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'bcdescPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'bcdescMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bcdescTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-desc,{{WRAPPER}} .ec-iu-b-center-desc p',				
			]
		);
		$this->start_controls_tabs( 'tabsbcDesctyle' );
		$this->start_controls_tab(
			'tabbcDescNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bcdescColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bcdescBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-center-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bcdescBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-center-desc',
			]
		);
		$this->add_responsive_control(
			'bcdescBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-center-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bcdescShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bcdescTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-center-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bcdescTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-desc',
			]
		);
		$this->add_control(
			'bcdescTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bcdescTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbcDescHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bcdescColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bcdescBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bcdescBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc',
			]
		);
		$this->add_responsive_control(
			'bcdescBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bcdescShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'bcdescTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'bcdescTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc',
			]
		);
		$this->add_control(
			'bcdescTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bcdescTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-center:hover .ec-iu-b-center-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bCListssection',
			[
				'label' => esc_html__( 'Back Center Lists', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beCentercontent' => 'lists',
				],
			]
		);
		$this->add_responsive_control(
			'bclistMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc-lists li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bclistTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-desc-lists li',
			]
		);
		$this->start_controls_tabs( 'tabsbclistStyle' );
		$this->start_controls_tab(
			'tabbclistN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bclistColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc-lists li' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbclistH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bclistColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-desc-lists li' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bCButtonsection',
			[
				'label' => esc_html__( 'Back Center Button', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'bcbuttonPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'bcbuttonMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bcbuttonTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-button',				
			]
		);
		$this->start_controls_tabs( 'tabsbcButtonStyle' );
		$this->start_controls_tab(
			'tabbcButtonN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bcbuttonColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bcbuttonBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-center-button',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bcbuttonBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-center-button',
			]
		);
		$this->add_responsive_control(
			'bcbuttonBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-center-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bcbuttonShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-button',
			]
		);
		$this->add_control(
			'bcbuttonTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bcbuttonTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbcButtonHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'bcbuttonColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'bcbuttonBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-center-button:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'bcbuttonBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-center-button:hover',
			]
		);
		$this->add_responsive_control(
			'bcbuttonBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-center-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'bcbuttonShadowH',
				'selector' => '{{WRAPPER}} .ec-iu-b-center-button:hover',
			]
		);
		$this->add_control(
			'bcbuttonTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'bcbuttonTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-center-button:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bRTitlesection',
			[
				'label' => esc_html__( 'Back Right Title', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'brtitlePadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'brtitleMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'brtitleTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-title',				
			]
		);
		$this->start_controls_tabs( 'tabsbrTitletyle' );
		$this->start_controls_tab(
			'tabbrTitleNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brtitleColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'brtitleBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-right-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'brtitleBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-right-title',
			]
		);
		$this->add_responsive_control(
			'brtitleBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-right-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'brtitleShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'brtitleTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-right-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'brtitleTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-title',
			]
		);
		$this->add_control(
			'brtitleTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'brtitleTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbrTitleHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brtitleColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'brtitleBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'brtitleBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title',
			]
		);
		$this->add_responsive_control(
			'brtitleBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'brtitleShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'brtitleTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'brtitleTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title',
			]
		);
		$this->add_control(
			'brtitleTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'brtitleTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-right .ec-iu-b-right-title' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bRSepsection',
			[
				'label' => esc_html__( 'Back Right Seprator', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beRightTitleSeprator' => 'yes',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'brSepBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-back-right-hr-wrap',
			]
		);
		$this->add_responsive_control(
			'brSepBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-back-right-hr-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_responsive_control(
			'brSepWidth',		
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
				  '{{WRAPPER}} .ec-iu-back-right-hr-wrap' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->add_responsive_control(
			'brSepHWidth',		
			[		
				'label' => esc_html__( 'Hover Width', 'essential-classy-addons-for-elementor' ),		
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
				  '{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-hr' => 'width:{{SIZE}}{{UNIT}};',
			  ],		
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'bRDescsection',
			[
				'label' => esc_html__( 'Back Right Description', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beRightcontent' => 'editor',
				],
			]
		);
		$this->add_responsive_control(
			'brdTextAlign',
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
                    '{{WRAPPER}} .ec-iu-b-right-desc' => 'text-align:{{VALUE}};',
                ],
			]
		);
		$this->add_responsive_control(
			'brdescPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'brdescMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'brdescTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-desc,{{WRAPPER}} .ec-iu-b-right-desc p',				
			]
		);
		$this->start_controls_tabs( 'tabsbrDesctyle' );
		$this->start_controls_tab(
			'tabbrDescNorm',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brdescColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'brdescBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-right-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'brdescBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-right-desc',
			]
		);
		$this->add_responsive_control(
			'brdescBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-right-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'brdescShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'brdescTextShadowN',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-right-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'brdescTextStrokeN',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-desc',
			]
		);
		$this->add_control(
			'brdescTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'brdescTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbrDescHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brdescColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'brdescBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'brdescBorderH',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc',
			]
		);
		$this->add_responsive_control(
			'brdescBrH',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'brdescShadowH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			[
				'name' => 'brdescTextShadowH',
				'label'      => esc_html__( 'Text Shadow', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc',
			]
		);
		$this->add_group_control(
			Group_Control_Text_Stroke::get_type(),
			[
				'name' => 'brdescTextStrokeH',
				'selector' => '{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc',
			]
		);
		$this->add_control(
			'brdescTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'brdescTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-info-unfold-right:hover .ec-iu-b-right-desc' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bRListssection',
			[
				'label' => esc_html__( 'Back Right Lists', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => [
					'beRightcontent' => 'lists',
				],
			]
		);
		$this->add_responsive_control(
			'brlistMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc-lists li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'brlistTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-desc-lists li',
			]
		);
		$this->start_controls_tabs( 'tabsbrlistStyle' );
		$this->start_controls_tab(
			'tabbrlistN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brlistColor',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc-lists li' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbrlistH',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brlistColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-desc-lists li' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		$this->start_controls_section(
			'bRButtonsection',
			[
				'label' => esc_html__( 'Back Right Button', 'essential-classy-addons-for-elementor' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'brbuttonPadding',
			[
				'label' => esc_html__( 'Padding', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_responsive_control(
			'brbuttonMargin',
			[
				'label' => esc_html__( 'Margin', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px','%', 'em'],				
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],				
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'brbuttonTypo',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-button',				
			]
		);
		$this->start_controls_tabs( 'tabsbrButtonStyle' );
		$this->start_controls_tab(
			'tabbrButtonN',
			[
				'label' => esc_html__( 'Normal', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brbuttonColorN',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'brbuttonBgN',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-right-button',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'brbuttonBorderN',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-right-button',
			]
		);
		$this->add_responsive_control(
			'brbuttonBrN',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-right-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'brbuttonShadowN',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-button',
			]
		);
		$this->add_control(
			'brbuttonTransitionN',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'brbuttonTransformN',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'tabbrButtonHover',
			[
				'label' => esc_html__( 'Hover', 'essential-classy-addons-for-elementor' ),
			]
		);
		$this->add_control(
			'brbuttonColorH',
			[
				'label' => esc_html__( 'Color', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'      => 'brbuttonBgH',
				'types'     => [ 'classic', 'gradient' ],
				'selector'  => '{{WRAPPER}} .ec-iu-b-right-button:hover',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'brbuttonBorder',
				'label' => esc_html__( 'Border', 'essential-classy-addons-for-elementor' ),
				'selector' => '{{WRAPPER}} .ec-iu-b-right-button:hover',
			]
		);
		$this->add_responsive_control(
			'brbuttonBr',
			[
				'label'      => esc_html__( 'Border Radius', 'essential-classy-addons-for-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .ec-iu-b-right-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',				
				],	
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'brbuttonShadowH',
				'selector' => '{{WRAPPER}} .ec-iu-b-right-button:hover',
			]
		);
		$this->add_control(
			'brbuttonTransitionH',
			[
				'label' => esc_html__( 'Transition css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'all .3s linear', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button:hover' => 'transition:{{VALUE}};'
				],	
			]
		);
		$this->add_control(
			'brbuttonTransformH',
			[
				'label' => esc_html__( 'Transform css', 'essential-classy-addons-for-elementor' ),
				'type' => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'skew(-20deg)', 'essential-classy-addons-for-elementor' ),
				'selectors' => [
					'{{WRAPPER}} .ec-iu-b-right-button:hover' => 'transform: {{VALUE}};-ms-transform: {{VALUE}};-moz-transform: {{VALUE}};-webkit-transform: {{VALUE}};'
				],	
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
	}
	
	 protected function render() {
        $settings = $this->get_settings_for_display();
		$feTitleOP = $beLeftTitleOP = $beCenterTitleOP = $beRightTitleOP = $feDescOP = $beLeftDescOP = $beCenterDescOP = $beRightDescOP = $beLeftButtonLinkTarget = $beLeftButtonLinkNoFollow = $beLeftButtonOP = $beCenterButtonLinkTarget = $beCenterButtonLinkNoFollow = $beCenterButtonOP = $beRightButtonLinkTarget = $beRightButtonLinkNoFollow = $beRightButtonOP = $feButtonOP = '';
		
		$feTitle=!empty($settings["feTitle"]) ? $settings["feTitle"] : '';		
		$feTitleTag=!empty($settings["feTitleTag"]) ? $settings["feTitleTag"] : 'h1';
		if(!empty($feTitle)){
			$feTitleOP = '<'.\EcafeHelper::check_and_validate_html_tag($feTitleTag).' class="ec-iu-f-title ec-iu-title">'.esc_html($feTitle).'</'.\EcafeHelper::check_and_validate_html_tag($feTitleTag).'>';
		}
		$feTitleSeprator = isset($settings['feTitleSeprator']) ? $settings['feTitleSeprator'] : '';
		$fecontent = !empty($settings['fecontent']) ? $settings['fecontent'] : 'editor';
		if(!empty($fecontent)){
			if($fecontent == 'editor'){
				$feDesc=!empty($settings["feDesc"]) ? $settings["feDesc"] : '';
				if(!empty($feDesc)){
					$feDescOP = '<div class="ec-iu-f-desc ec-iu-desc">'.wp_kses_post($feDesc).'</div>';
				}
			}else if($fecontent == 'lists'){
				$index=0;
				$feDescOP = '<ul class="ec-iu-f-desc-lists ec-iu-desc-lists">';
				foreach($settings["felistsGet"] as $index => $item) {
					$feDescOP .= '<li class="ec-iu-f-desc-list">';
					if(!empty($item['felistsText'])){
						$feDescOP .= '<span class="ec-iu-f-desc-list-text">'.esc_attr($item['felistsText']).'</span>';
					}
					$index++;
					$feDescOP .= '</li>'; 
				}
				$feDescOP .= '</ul>';
			}
		}
		
		$feButtonText=!empty($settings["feButtonText"]) ? $settings["feButtonText"] : 'Read More...';
		if(!empty($feButtonText)){
			$feButtonOP = '<div class="ec-iu-f-button ec-iu-button">'.esc_attr($feButtonText).'</div>';
		}
		$beLeftTitle=!empty($settings["beLeftTitle"]) ? $settings["beLeftTitle"] : '';
		$beLeftTitleTag=!empty($settings["beLeftTitleTag"]) ? $settings["beLeftTitleTag"] : 'h1';
		if(!empty($beLeftTitle)){
			$beLeftTitleOP = '<'.\EcafeHelper::check_and_validate_html_tag($beLeftTitleTag).' class="ec-iu-b-left-title ec-iu-title">'.esc_html($beLeftTitle).'</'.\EcafeHelper::check_and_validate_html_tag($beLeftTitleTag).'>';
		}
		$beLeftTitleSeprator = isset($settings['beLeftTitleSeprator']) ? $settings['beLeftTitleSeprator'] : '';
		$beLeftcontent = !empty($settings['beLeftcontent']) ? $settings['beLeftcontent'] : 'editor';
		if(!empty($beLeftcontent)){
			if($beLeftcontent == 'editor'){
				$beLeftDesc=!empty($settings["beLeftDesc"]) ? $settings["beLeftDesc"] : '';
				if(!empty($beLeftDesc)){
					$beLeftDescOP = '<div class="ec-iu-b-left-desc ec-iu-desc">'.wp_kses_post($beLeftDesc).'</div>';
				}
			}else if($beLeftcontent == 'lists'){
				$indexleft=0;
				$beLeftDescOP = '<ul class="ec-iu-b-left-desc-lists ec-iu-desc-lists">';
				foreach($settings["beLeftlistsGet"] as $indexleft => $item) {
					$beLeftDescOP .= '<li class="ec-iu-b-left-desc-list">';
					if(!empty($item['beLeftlistsText'])){
						$beLeftDescOP .= '<span class="ec-iu-b-left-desc-list-text">'.esc_attr($item['beLeftlistsText']).'</span>';
					}
					$indexleft++;
					$beLeftDescOP .= '</li>'; 
				}
				$beLeftDescOP .= '</ul>';
			}
		}		
		$beLeftButtonText=!empty($settings["beLeftButtonText"]) ? $settings["beLeftButtonText"] : '';
		$beLeftButtonLink=!empty($settings["beLeftButtonLink"]["url"]) ? esc_url($settings["beLeftButtonLink"]["url"]) : '';
		$beLeftButtonLinkBox = isset($settings['beLeftButtonLinkBox']) ? $settings['beLeftButtonLinkBox'] : '';		
		if(!empty($beLeftButtonLink)){							
			$beLeftButtonLinkTarget = $settings['beLeftButtonLink']['is_external'] ? ' target="_blank"' : '';
			$beLeftButtonLinkNoFollow = $settings['beLeftButtonLink']['nofollow'] ? ' rel="nofollow"' : '';
		}
		if(!empty($beLeftButtonText)){
			if(isset($beLeftButtonLinkBox) && $beLeftButtonLinkBox=='yes'){
				$beLeftButtonOP = '<div class="ec-iu-b-left-button ec-iu-button">'.esc_html($beLeftButtonText).'</div>';
			}else{
				$beLeftButtonOP = '<a class="ec-iu-b-left-button ec-iu-button" href="'.$beLeftButtonLink.'"' . $beLeftButtonLinkTarget . $beLeftButtonLinkNoFollow . '>'.esc_html($beLeftButtonText).'</a>';				
			}
		}

		$beCenterTitle=!empty($settings["beCenterTitle"]) ? $settings["beCenterTitle"] : '';
		$beCenterTitleTag=!empty($settings["beCenterTitleTag"]) ? $settings["beCenterTitleTag"] : 'h1';
		if(!empty($beCenterTitle)){
			$beCenterTitleOP = '<'.\EcafeHelper::check_and_validate_html_tag($beCenterTitleTag).' class="ec-iu-b-center-title ec-iu-title">'.esc_html($beCenterTitle).'</'.\EcafeHelper::check_and_validate_html_tag($beCenterTitleTag).'>';
		}
		$beCenterTitleSeprator = isset($settings['beCenterTitleSeprator']) ? $settings['beCenterTitleSeprator'] : '';
		$beCentercontent = !empty($settings['beCentercontent']) ? $settings['beCentercontent'] : 'editor';
		if(!empty($beCentercontent)){
			if($beCentercontent == 'editor'){
				$beCenterDesc=!empty($settings["beCenterDesc"]) ? $settings["beCenterDesc"] : '';
				if(!empty($beCenterDesc)){
					$beCenterDescOP = '<div class="ec-iu-b-center-desc ec-iu-desc">'.wp_kses_post($beCenterDesc).'</div>';
				}
			}else if($beCentercontent == 'lists'){
				$indexcenter=0;
				$beCenterDescOP = '<ul class="ec-iu-b-center-desc-lists ec-iu-desc-lists">';
				foreach($settings["beCenterlistsGet"] as $indexcenter => $item) {
					$beCenterDescOP .= '<li class="ec-iu-b-center-desc-list">';
					if(!empty($item['beCenterlistsText'])){
						$beCenterDescOP .= '<span class="ec-iu-b-center-desc-list-text">'.esc_attr($item['beCenterlistsText']).'</span>';
					}
					$indexcenter++;
					$beCenterDescOP .= '</li>'; 
				}
				$beCenterDescOP .= '</ul>';
			}
		}		
		$beCenterButtonText=!empty($settings["beCenterButtonText"]) ? $settings["beCenterButtonText"] : '';
		$beCenterButtonLink=!empty($settings["beCenterButtonLink"]["url"]) ? esc_url($settings["beCenterButtonLink"]["url"]) : '';
		$beCenterButtonLinkBox = isset($settings['beCenterButtonLinkBox']) ? $settings['beCenterButtonLinkBox'] : '';		
		if(!empty($beCenterButtonLink)){							
			$beCenterButtonLinkTarget = $settings['beCenterButtonLink']['is_external'] ? ' target="_blank"' : '';
			$beCenterButtonLinkNoFollow = $settings['beCenterButtonLink']['nofollow'] ? ' rel="nofollow"' : '';
		}
		if(!empty($beCenterButtonText)){
			if(isset($beCenterButtonLinkBox) && $beCenterButtonLinkBox=='yes'){
				$beCenterButtonOP = '<div class="ec-iu-b-center-button ec-iu-button">'.esc_html($beCenterButtonText).'</div>';
			}else{
				$beCenterButtonOP = '<a class="ec-iu-b-center-button ec-iu-button" href="'.$beCenterButtonLink.'"' . $beCenterButtonLinkTarget . $beCenterButtonLinkNoFollow . '>'.esc_html($beCenterButtonText).'</a>';				
			}
		}

		$beRightTitle=!empty($settings["beRightTitle"]) ? $settings["beRightTitle"] : '';
		$beRightTitleTag=!empty($settings["beRightTitleTag"]) ? $settings["beRightTitleTag"] : 'h1';
		if(!empty($beRightTitle)){
			$beRightTitleOP = '<'.\EcafeHelper::check_and_validate_html_tag($beRightTitleTag).' class="ec-iu-b-right-title ec-iu-title">'.esc_html($beRightTitle).'</'.\EcafeHelper::check_and_validate_html_tag($beRightTitleTag).'>';
		}
		$beRightTitleSeprator = isset($settings['beRightTitleSeprator']) ? $settings['beRightTitleSeprator'] : '';
		$beRightcontent = !empty($settings['beRightcontent']) ? $settings['beRightcontent'] : 'editor';
		if(!empty($beRightcontent)){
			if($beRightcontent == 'editor'){
				$beRightDesc=!empty($settings["beRightDesc"]) ? $settings["beRightDesc"] : '';
				if(!empty($beRightDesc)){
					$beRightDescOP = '<div class="ec-iu-b-right-desc ec-iu-desc">'.wp_kses_post($beRightDesc).'</div>';
				}
			}else if($beRightcontent == 'lists'){
				$indexright=0;
				$beRightDescOP = '<ul class="ec-iu-b-right-desc-lists ec-iu-desc-lists">';
				foreach($settings["beRightlistsGet"] as $indexright => $item) {
					$beRightDescOP .= '<li class="ec-iu-b-right-desc-list">';
					if(!empty($item['beRightlistsText'])){
						$beRightDescOP .= '<span class="ec-iu-b-right-desc-list-text">'.esc_attr($item['beRightlistsText']).'</span>';
					}
					$indexright++;
					$beRightDescOP .= '</li>';
				}
				$beRightDescOP .= '</ul>';
			}
		}		
		$beRightButtonText=!empty($settings["beRightButtonText"]) ? $settings["beRightButtonText"] : '';
		$beRightButtonLink=!empty($settings["beRightButtonLink"]["url"]) ? esc_url($settings["beRightButtonLink"]["url"]) : '';
		$beRightButtonLinkBox = isset($settings['beRightButtonLinkBox']) ? $settings['beRightButtonLinkBox'] : '';		
		if(!empty($beRightButtonLink)){							
			$beRightButtonLinkTarget = $settings['beRightButtonLink']['is_external'] ? ' target="_blank"' : '';
			$beRightButtonLinkNoFollow = $settings['beRightButtonLink']['nofollow'] ? ' rel="nofollow"' : '';
		}
		if(!empty($beRightButtonText)){
			if(isset($beRightButtonLinkBox) && $beRightButtonLinkBox=='yes'){
				$beRightButtonOP = '<div class="ec-iu-b-right-button ec-iu-button">'.esc_html($beRightButtonText).'</div>';
			}else{
				$beRightButtonOP = '<a class="ec-iu-b-right-button ec-iu-button" href="'.$beRightButtonLink.'"' . $beRightButtonLinkTarget . $beRightButtonLinkNoFollow . '>'.esc_html($beRightButtonText).'</a>';				
			}
		}

		$output = '<div class="ec-info-unfold-wrapper">';
		$output .= '<div class="ec-info-unfold-left">';
		$output .= '<div class="ec-info-unfold-front">';
		$output .= '<div class="ec-info-unfold-content">';
					$output .= $feTitleOP;
					if(isset($feTitleSeprator) && $feTitleSeprator=='yes'){
						$output .= '<hr class="ec-iu-front-hr-wrap ec-iu-hr">';
					}
					$output .= $feDescOP;
					$output .= $feButtonOP;
		$output .= '</div>';
		$output .= '</div>';
		$output .= '<div class="ec-info-unfold-back">';		
			if(isset($beLeftButtonLinkBox) && $beLeftButtonLinkBox=='yes'){
				$output .= '<a class="ec-info-unfold-content" href="'.$beLeftButtonLink.'"' . $beLeftButtonLinkNoFollow . $beLeftButtonLinkTarget . '>';
			}else{
				$output .= '<div class="ec-info-unfold-content">';
			}				
				$output .= $beLeftTitleOP;
				if(isset($beLeftTitleSeprator) && $beLeftTitleSeprator=='yes'){
					$output .= '<hr class="ec-iu-back-left-hr-wrap ec-iu-hr">';
				}
				$output .= $beLeftDescOP;
				$output .= $beLeftButtonOP;
			if(isset($beLeftButtonLinkBox) && $beLeftButtonLinkBox=='yes'){
				$output .= '</a>';
			}else{
				$output .= '</div>';
			}
		$output .= '</div>';
		$output .= '</div>';
		$output .= '<div class="ec-info-unfold-center">';
			if(isset($beCenterButtonLinkBox) && $beCenterButtonLinkBox=='yes'){
				$output .= '<a class="ec-info-unfold-content" href="'.$beCenterButtonLink.'"' . $beCenterButtonLinkNoFollow . $beCenterButtonLinkTarget . '>';
			}else{
				$output .= '<div class="ec-info-unfold-content">';
			}
				$output .= $beCenterTitleOP;
				if(isset($beCenterTitleSeprator) && $beCenterTitleSeprator=='yes'){
					$output .= '<hr class="ec-iu-back-center-hr-wrap ec-iu-hr">';
				}
				$output .= $beCenterDescOP;
				$output .= $beCenterButtonOP;
			if(isset($beCenterButtonLinkBox) && $beCenterButtonLinkBox=='yes'){
				$output .= '</a>';
			}else{
				$output .= '</div>';
			}			
		$output .= '</div>';
		$output .= '<div class="ec-info-unfold-right">';			
			if(isset($beRightButtonLinkBox) && $beRightButtonLinkBox=='yes'){
				$output .= '<a class="ec-info-unfold-content" href="'.$beRightButtonLink.'"' . $beRightButtonLinkNoFollow . $beRightButtonLinkTarget . '>';
			}else{
				$output .= '<div class="ec-info-unfold-content">';
			}
				$output .= $beRightTitleOP;
				if(isset($beRightTitleSeprator) && $beRightTitleSeprator=='yes'){
					$output .= '<hr class="ec-iu-back-right-hr-wrap ec-iu-hr">';
				}
				$output .= $beRightDescOP;
				$output .= $beRightButtonOP;
			if(isset($beRightButtonLinkBox) && $beRightButtonLinkBox=='yes'){
				$output .= '</a>';
			}else{
				$output .= '</div>';
			}
			$output .= '</div>';
			$output .= '<button class="ec-info-unfold-close" style="display: none;">✕</button>';
		$output .= '</div>';			
		

		echo wp_kses_normalize_entities($output);
	}
}