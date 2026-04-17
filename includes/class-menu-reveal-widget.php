<?php
if (! defined('ABSPATH')) {
	exit;
}

class RB_Offcanvas_Widget extends \Elementor\Widget_Base
{
	public function get_name()
	{
		return 'rb_offcanvas';
	}

	public function get_title()
	{
		return esc_html__('Offcanvas', 'rb-offcanvas');
	}

	public function get_icon()
	{
		return 'eicon-menu-bar';
	}

	public function get_categories()
	{
		return array('general');
	}

	public function get_keywords()
	{
		return array('menu', 'overlay', 'fullscreen', 'animation', 'gsap');
	}

	public function get_style_depends()
	{
		return array('rb-widget');
	}

	public function get_script_depends()
	{
		return array('rb-widget');
	}

	protected function register_controls()
	{
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__('Content', 'rb-offcanvas'),
			)
		);

		$this->add_control(
			'menu_button_text',
			array(
				'label'       => esc_html__('Open Button Text', 'rb-offcanvas'),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'Menu',
				'label_block' => true,
			)
		);

		$this->add_control(
			'close_button_text',
			array(
				'label'       => esc_html__('Close Button Text', 'rb-offcanvas'),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'Close',
				'label_block' => true,
			)
		);

		$menu_repeater = new \Elementor\Repeater();
		$menu_repeater->add_control(
			'label',
			array(
				'label'       => esc_html__('Label', 'rb-offcanvas'),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);
		$menu_repeater->add_control(
			'link',
			array(
				'label'         => esc_html__('Link', 'rb-offcanvas'),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => 'https://example.com',
				'show_external' => true,
			)
		);

		$this->add_control(
			'menu_items',
			array(
				'label'       => esc_html__('Menu Items', 'rb-offcanvas'),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $menu_repeater->get_controls(),
				'default'     => array(
					array('label' => 'Home'),
					array('label' => 'About'),
					array('label' => 'Service'),
					array('label' => 'Contact'),
				),
				'title_field' => '{{{ label }}}',
			)
		);

		$this->add_control(
			'address_heading',
			array(
				'label'     => esc_html__('Address / Info', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		for ($i = 1; $i <= 4; $i++) {
			$this->add_control(
				'address_line_' . $i,
				array(
					'label'       => sprintf(esc_html__('Address Line %d', 'rb-offcanvas'), $i),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'default'     => array(
						'2nd Floor, Plot # 9/2,',
						'Road, 05 BLOCK # B,',
						'Dhaka 1216',
						'',
					)[ $i - 1 ],
					'label_block' => true,
				)
			);
		}

		$social_repeater = new \Elementor\Repeater();
		$social_repeater->add_control(
			'label',
			array(
				'label'       => esc_html__('Label', 'rb-offcanvas'),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__('Facebook', 'rb-offcanvas'),
				'label_block' => true,
			)
		);
		$social_repeater->add_control(
			'link',
			array(
				'label'         => esc_html__('Link', 'rb-offcanvas'),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => 'https://example.com',
				'show_external' => true,
			)
		);

		$this->add_control(
			'social_items',
			array(
				'label'       => esc_html__('Social Items', 'rb-offcanvas'),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $social_repeater->get_controls(),
				'default'     => array(
					array('label' => 'Facebook'),
					array('label' => 'Instagram'),
					array('label' => 'LinkedIn'),
					array('label' => 'YouTube'),
				),
				'title_field' => '{{{ label }}}',
			)
		);

		$this->add_control(
			'title_text',
			array(
				'label'       => esc_html__('Large Title', 'rb-offcanvas'),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'RONY',
				'label_block' => true,
			)
		);

		$this->add_control(
			'media_image',
			array(
				'label'   => esc_html__('Media Image', 'rb-offcanvas'),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$this->add_control(
			'media_image_link',
			array(
				'label'         => esc_html__('Image Link', 'rb-offcanvas'),
				'type'          => \Elementor\Controls_Manager::URL,
				'placeholder'   => 'https://example.com',
				'show_external' => true,
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_colors',
			array(
				'label' => esc_html__('Global Colors', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'primary_color',
			array(
				'label'   => esc_html__('Text Color', 'rb-offcanvas'),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#e4e8ed',
				'selectors' => array(
					'{{WRAPPER}} .RB-widget' => '--RB-primary: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'secondary_color',
			array(
				'label'   => esc_html__('Background Color', 'rb-offcanvas'),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#191919',
				'selectors' => array(
					'{{WRAPPER}} .RB-widget' => '--RB-secondary: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accent_color',
			array(
				'label'   => esc_html__('Button Circle Color', 'rb-offcanvas'),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#d82e2e',
				'selectors' => array(
					'{{WRAPPER}} .RB-widget' => '--RB-accent: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_nav',
			array(
				'label' => esc_html__('Open Menu Button', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->start_controls_tabs('nav_button_tabs');

		$this->start_controls_tab(
			'nav_button_tab_normal',
			array(
				'label' => esc_html__('Normal', 'rb-offcanvas'),
			)
		);

		$this->add_control(
			'nav_button_text_color',
			array(
				'label'     => esc_html__('Button Text Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#e4e8ed',
				'selectors' => array(
					'{{WRAPPER}} .RB-nav__button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'nav_button_bg_color',
			array(
				'label'     => esc_html__('Button Background', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#191919',
				'selectors' => array(
					'{{WRAPPER}} .RB-nav__button' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'nav_button_circle_color',
			array(
				'label'     => esc_html__('Button Circle Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#d82e2e',
				'selectors' => array(
					'{{WRAPPER}} .RB-nav__button-circle' => 'background: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'nav_button_tab_hover',
			array(
				'label' => esc_html__('Hover', 'rb-offcanvas'),
			)
		);

		$this->add_control(
			'nav_button_text_color_hover',
			array(
				'label'     => esc_html__('Text Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-nav__button:hover, {{WRAPPER}} .RB-nav__button:focus-visible' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'nav_button_bg_color_hover',
			array(
				'label'     => esc_html__('Background', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-nav__button:hover, {{WRAPPER}} .RB-nav__button:focus-visible' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'nav_button_circle_color_hover',
			array(
				'label'     => esc_html__('Circle Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-nav__button:hover .RB-nav__button-circle, {{WRAPPER}} .RB-nav__button:focus-visible .RB-nav__button-circle' => 'background: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'nav_padding',
			array(
				'label'      => esc_html__('Nav Padding', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%', 'em', 'rem'),
				'selectors'  => array(
					'{{WRAPPER}} .RB-nav' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'nav_button_padding',
			array(
				'label'      => esc_html__('Button Padding', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%', 'em', 'rem'),
				'selectors'  => array(
					'{{WRAPPER}} .RB-nav__button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'nav_button_radius',
			array(
				'label'      => esc_html__('Button Border Radius', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%', 'em', 'rem'),
				'selectors'  => array(
					'{{WRAPPER}} .RB-nav__button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'nav_gap',
			array(
				'label'      => esc_html__('Nav Gap', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-nav' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_panel',
			array(
				'label' => esc_html__('Overlay Panel', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'menu_top_padding',
			array(
				'label'      => esc_html__('Top Offset', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vh'),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 240,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu' => 'padding-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'panel_padding',
			array(
				'label'      => esc_html__('Panel Padding', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%', 'em', 'rem'),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_width',
			array(
				'label'      => esc_html__('Wrapper Width', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 200,
						'max' => 2000,
					),
					'%' => array(
						'min' => 10,
						'max' => 100,
					),
					'vw' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__wrapper' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_height',
			array(
				'label'      => esc_html__('Wrapper Height', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vh', '%'),
				'range'      => array(
					'px' => array(
						'min' => 200,
						'max' => 2000,
					),
					'vh' => array(
						'min' => 10,
						'max' => 100,
					),
					'%' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__wrapper' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'panel_gap',
			array(
				'label'      => esc_html__('Panel Gap', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 160,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__wrapper' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'section_gap',
			array(
				'label'      => esc_html__('Section Gap', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 160,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__top' => 'gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .RB-menu__bottom' => 'gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .RB-menu__info' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_top',
			array(
				'label' => esc_html__('Top Section Layout', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'top_flex_direction',
			array(
				'label'     => esc_html__('Direction', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'row',
				'options'   => array(
					'row'            => esc_html__('Row', 'rb-offcanvas'),
					'column'         => esc_html__('Column', 'rb-offcanvas'),
					'row-reverse'    => esc_html__('Row Reverse', 'rb-offcanvas'),
					'column-reverse' => esc_html__('Column Reverse', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__top' => 'flex-direction: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'top_justify_content',
			array(
				'label'     => esc_html__('Justify Content', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'space-between',
				'options'   => array(
					'flex-start'    => esc_html__('Start', 'rb-offcanvas'),
					'center'        => esc_html__('Center', 'rb-offcanvas'),
					'flex-end'      => esc_html__('End', 'rb-offcanvas'),
					'space-between' => esc_html__('Space Between', 'rb-offcanvas'),
					'space-around'  => esc_html__('Space Around', 'rb-offcanvas'),
					'space-evenly'  => esc_html__('Space Evenly', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__top' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'top_align_items',
			array(
				'label'     => esc_html__('Align Items', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'stretch',
				'options'   => array(
					'stretch'    => esc_html__('Stretch', 'rb-offcanvas'),
					'flex-start' => esc_html__('Start', 'rb-offcanvas'),
					'center'     => esc_html__('Center', 'rb-offcanvas'),
					'flex-end'   => esc_html__('End', 'rb-offcanvas'),
					'baseline'   => esc_html__('Baseline', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__top' => 'align-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'top_flex_wrap',
			array(
				'label'     => esc_html__('Wrap', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'nowrap',
				'options'   => array(
					'nowrap'       => esc_html__('No Wrap', 'rb-offcanvas'),
					'wrap'         => esc_html__('Wrap', 'rb-offcanvas'),
					'wrap-reverse' => esc_html__('Wrap Reverse', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__top' => 'flex-wrap: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_bottom',
			array(
				'label' => esc_html__('Bottom Section Layout', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'bottom_flex_direction',
			array(
				'label'     => esc_html__('Direction', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'row',
				'options'   => array(
					'row'            => esc_html__('Row', 'rb-offcanvas'),
					'column'         => esc_html__('Column', 'rb-offcanvas'),
					'row-reverse'    => esc_html__('Row Reverse', 'rb-offcanvas'),
					'column-reverse' => esc_html__('Column Reverse', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__bottom' => 'flex-direction: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'bottom_justify_content',
			array(
				'label'     => esc_html__('Justify Content', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'space-between',
				'options'   => array(
					'flex-start'    => esc_html__('Start', 'rb-offcanvas'),
					'center'        => esc_html__('Center', 'rb-offcanvas'),
					'flex-end'      => esc_html__('End', 'rb-offcanvas'),
					'space-between' => esc_html__('Space Between', 'rb-offcanvas'),
					'space-around'  => esc_html__('Space Around', 'rb-offcanvas'),
					'space-evenly'  => esc_html__('Space Evenly', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__bottom' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'bottom_align_items',
			array(
				'label'     => esc_html__('Align Items', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'stretch',
				'options'   => array(
					'stretch'    => esc_html__('Stretch', 'rb-offcanvas'),
					'flex-start' => esc_html__('Start', 'rb-offcanvas'),
					'center'     => esc_html__('Center', 'rb-offcanvas'),
					'flex-end'   => esc_html__('End', 'rb-offcanvas'),
					'baseline'   => esc_html__('Baseline', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__bottom' => 'align-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'bottom_flex_wrap',
			array(
				'label'     => esc_html__('Wrap', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'nowrap',
				'options'   => array(
					'nowrap'       => esc_html__('No Wrap', 'rb-offcanvas'),
					'wrap'         => esc_html__('Wrap', 'rb-offcanvas'),
					'wrap-reverse' => esc_html__('Wrap Reverse', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__bottom' => 'flex-wrap: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'info_width',
			array(
				'label'      => esc_html__('Info Column Width', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%'),
				'range'      => array(
					'px' => array(
						'min' => 180,
						'max' => 600,
					),
					'%' => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__info' => 'flex-basis: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_info',
			array(
				'label' => esc_html__('Info Column Layout', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'info_gap',
			array(
				'label'      => esc_html__('Info Gap', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 160,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__info' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'info_flex_direction',
			array(
				'label'     => esc_html__('Direction', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'row',
				'options'   => array(
					'row'            => esc_html__('Row', 'rb-offcanvas'),
					'column'         => esc_html__('Column', 'rb-offcanvas'),
					'row-reverse'    => esc_html__('Row Reverse', 'rb-offcanvas'),
					'column-reverse' => esc_html__('Column Reverse', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__info' => 'flex-direction: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'info_justify_content',
			array(
				'label'     => esc_html__('Justify Content', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'space-between',
				'options'   => array(
					'flex-start'    => esc_html__('Start', 'rb-offcanvas'),
					'center'        => esc_html__('Center', 'rb-offcanvas'),
					'flex-end'      => esc_html__('End', 'rb-offcanvas'),
					'space-between' => esc_html__('Space Between', 'rb-offcanvas'),
					'space-around'  => esc_html__('Space Around', 'rb-offcanvas'),
					'space-evenly'  => esc_html__('Space Evenly', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__info' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'info_align_items',
			array(
				'label'     => esc_html__('Align Items', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'stretch',
				'options'   => array(
					'stretch'    => esc_html__('Stretch', 'rb-offcanvas'),
					'flex-start' => esc_html__('Start', 'rb-offcanvas'),
					'center'     => esc_html__('Center', 'rb-offcanvas'),
					'flex-end'   => esc_html__('End', 'rb-offcanvas'),
					'baseline'   => esc_html__('Baseline', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__info' => 'align-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'info_flex_wrap',
			array(
				'label'     => esc_html__('Wrap', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'nowrap',
				'options'   => array(
					'nowrap'       => esc_html__('No Wrap', 'rb-offcanvas'),
					'wrap'         => esc_html__('Wrap', 'rb-offcanvas'),
					'wrap-reverse' => esc_html__('Wrap Reverse', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__info' => 'flex-wrap: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_height',
			array(
				'label'      => esc_html__('Media Height', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vh'),
				'range'      => array(
					'px' => array(
						'min' => 120,
						'max' => 800,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__media' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_image',
			array(
				'label' => esc_html__('Image Box', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'media_width',
			array(
				'label'      => esc_html__('Image Width', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 80,
						'max' => 1200,
					),
					'%' => array(
						'min' => 10,
						'max' => 100,
					),
					'vw' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__media' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_padding',
			array(
				'label'      => esc_html__('Image Padding', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%', 'em', 'rem'),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__media' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_margin',
			array(
				'label'      => esc_html__('Image Margin', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%', 'em', 'rem'),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__media' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'media_border',
				'label'    => esc_html__('Image Border', 'rb-offcanvas'),
				'selector' => '{{WRAPPER}} .RB-menu__media',
			)
		);

		$this->add_responsive_control(
			'media_border_radius',
			array(
				'label'      => esc_html__('Image Border Radius', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%', 'em', 'rem'),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .RB-menu__media-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .RB-menu__media img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'media_background_color',
			array(
				'label'     => esc_html__('Image Background', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__media' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'media_box_shadow',
				'label'    => esc_html__('Image Box Shadow', 'rb-offcanvas'),
				'selector' => '{{WRAPPER}} .RB-menu__media',
			)
		);

		$this->add_control(
			'media_object_fit',
			array(
				'label'   => esc_html__('Image Fit', 'rb-offcanvas'),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'cover',
				'options' => array(
					'cover'   => esc_html__('Cover', 'rb-offcanvas'),
					'contain' => esc_html__('Contain', 'rb-offcanvas'),
					'fill'    => esc_html__('Fill', 'rb-offcanvas'),
					'none'    => esc_html__('None', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__media img' => 'object-fit: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'media_object_position',
			array(
				'label'   => esc_html__('Image Position', 'rb-offcanvas'),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'center center' => esc_html__('Center', 'rb-offcanvas'),
					'left center'   => esc_html__('Left', 'rb-offcanvas'),
					'right center'  => esc_html__('Right', 'rb-offcanvas'),
					'center top'    => esc_html__('Top', 'rb-offcanvas'),
					'center bottom' => esc_html__('Bottom', 'rb-offcanvas'),
					'left top'      => esc_html__('Top Left', 'rb-offcanvas'),
					'right top'     => esc_html__('Top Right', 'rb-offcanvas'),
					'left bottom'   => esc_html__('Bottom Left', 'rb-offcanvas'),
					'right bottom'  => esc_html__('Bottom Right', 'rb-offcanvas'),
				),
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__media img' => 'object-position: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_typography',
			array(
				'label' => esc_html__('Text & Typography', 'rb-offcanvas'),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'menu_text_color',
			array(
				'label'     => esc_html__('Menu Text Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__page-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'menu_text_hover_color',
			array(
				'label'     => esc_html__('Menu Text Hover Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__page-link:hover, {{WRAPPER}} .RB-menu__page-link:focus-visible' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'info_text_color',
			array(
				'label'     => esc_html__('Info Text Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__location span, {{WRAPPER}} .RB-menu__social-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'info_text_hover_color',
			array(
				'label'     => esc_html__('Info Text Hover Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__social-link:hover, {{WRAPPER}} .RB-menu__social-link:focus-visible' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_text_color',
			array(
				'label'     => esc_html__('Title Text Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__title h2' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_text_hover_color',
			array(
				'label'     => esc_html__('Title Hover Color', 'rb-offcanvas'),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .RB-menu__title:hover h2' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'label'    => esc_html__('Button Typography', 'rb-offcanvas'),
				'selector' => '{{WRAPPER}} .RB-nav__button',
			)
		);

		$this->add_responsive_control(
			'page_font_size',
			array(
				'label'      => esc_html__('Menu Font Size', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 18,
						'max' => 120,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__page-link' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'info_font_size',
			array(
				'label'      => esc_html__('Info Font Size', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 40,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__location span' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .RB-menu__social-link' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__('Title Typography', 'rb-offcanvas'),
				'selector' => '{{WRAPPER}} .RB-menu__title h2',
			)
		);

		$this->add_responsive_control(
			'title_font_size',
			array(
				'label'      => esc_html__('Title Font Size', 'rb-offcanvas'),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', 'vw'),
				'range'      => array(
					'px' => array(
						'min' => 48,
						'max' => 700,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .RB-menu__title h2' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render_link_item($item, $tag, $class_name)
	{
		$label = isset($item['label']) ? $item['label'] : '';
		$link  = isset($item['link']) ? $item['link'] : array();

		if (empty($link['url'])) {
			printf(
				'<%1$s class="%2$s">%3$s</%1$s>',
				esc_attr($tag),
				esc_attr($class_name),
				esc_html($label)
			);
			return;
		}

		$target   = ! empty($link['is_external']) ? ' target="_blank"' : '';
		$rel      = array();

		if (! empty($link['nofollow'])) {
			$rel[] = 'nofollow';
		}

		if (! empty($link['is_external'])) {
			$rel[] = 'noopener';
		}

		$rel_attr = $rel ? ' rel="' . esc_attr(implode(' ', $rel)) . '"' : '';

		printf(
			'<a class="%1$s" href="%2$s"%3$s%4$s>%5$s</a>',
			esc_attr($class_name),
			esc_url($link['url']),
			$target,
			$rel_attr,
			esc_html($label)
		);
	}

	protected function render()
	{
		$settings   = $this->get_settings_for_display();
		$widget_id  = 'RB-' . $this->get_id();
		$title_text = isset($settings['title_text']) ? preg_replace('/\s+/', '', $settings['title_text']) : '';
		$open_text  = isset($settings['menu_button_text']) ? $settings['menu_button_text'] : 'Menu';
		$close_text = isset($settings['close_button_text']) ? $settings['close_button_text'] : 'Close';
		$primary    = isset($settings['primary_color']) ? $settings['primary_color'] : '#e4e8ed';
		$secondary  = isset($settings['secondary_color']) ? $settings['secondary_color'] : '#191919';
		$accent     = isset($settings['accent_color']) ? $settings['accent_color'] : '#d82e2e';
		$menu_items = ! empty($settings['menu_items']) && is_array($settings['menu_items']) ? $settings['menu_items'] : array();
		$socials    = ! empty($settings['social_items']) && is_array($settings['social_items']) ? $settings['social_items'] : array();
		$media      = ! empty($settings['media_image']) && is_array($settings['media_image']) ? $settings['media_image'] : array();
		$media_url  = ! empty($media['url']) ? $media['url'] : \Elementor\Utils::get_placeholder_image_src();
		$media_link = ! empty($settings['media_image_link']) && is_array($settings['media_image_link']) ? $settings['media_image_link'] : array();
		$link_url   = ! empty($media_link['url']) ? $media_link['url'] : '';
		$link_target = ! empty($media_link['is_external']) ? ' target="_blank"' : '';
		$link_rel   = array();

		if (! empty($media_link['nofollow'])) {
			$link_rel[] = 'nofollow';
		}

		if (! empty($media_link['is_external'])) {
			$link_rel[] = 'noopener';
		}

		$link_rel_attr = $link_rel ? ' rel="' . esc_attr(implode(' ', $link_rel)) . '"' : '';

		$this->add_render_attribute(
			'wrapper',
			array(
				'class'             => 'RB-widget',
				'data-widget-id'    => $widget_id,
				'data-open-text'    => $open_text,
				'data-close-text'   => $close_text,
				'style'             => sprintf(
					'--RB-primary:%1$s;--RB-secondary:%2$s;--RB-accent:%3$s;',
					esc_attr($primary),
					esc_attr($secondary),
					esc_attr($accent)
				),
			)
		);
?>
		<div <?php $this->print_render_attribute_string('wrapper'); ?>>
			<div class="RB-nav">
				<button class="RB-nav__button" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($widget_id); ?>-panel">
					<span class="RB-nav__button-text"><?php echo esc_html($open_text); ?></span>
					<span class="RB-nav__button-circle" aria-hidden="true"></span>
				</button>
			</div>

			<div class="RB-menu" id="<?php echo esc_attr($widget_id); ?>-panel" aria-hidden="true">
				<div class="RB-menu__wrapper">
					<div class="RB-menu__top">
						<div class="RB-menu__pages">
							<?php foreach ($menu_items as $item) : ?>
								<div class="RB-menu__page">
									<?php $this->render_link_item($item, 'span', 'RB-menu__page-link'); ?>
								</div>
							<?php endforeach; ?>
						</div>

						<div class="RB-menu__info">
							<div class="RB-menu__location">
								<?php for ($i = 1; $i <= 4; $i++) : ?>
									<?php if (! empty($settings['address_line_' . $i])) : ?>
										<span><?php echo esc_html($settings['address_line_' . $i]); ?></span>
									<?php endif; ?>
								<?php endfor; ?>
							</div>

							<div class="RB-menu__social">
								<?php foreach ($socials as $item) : ?>
									<?php $this->render_link_item($item, 'span', 'RB-menu__social-link'); ?>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="RB-menu__bottom">
						<div class="RB-menu__media">
							<?php if ($media_url) : ?>
								<?php if ($link_url) : ?>
									<a class="RB-menu__media-link" href="<?php echo esc_url($link_url); ?>" <?php echo $link_target; ?><?php echo $link_rel_attr; ?>>
										<img src="<?php echo esc_url($media_url); ?>" alt="<?php echo esc_attr($settings['title_text']); ?>" />
									</a>
								<?php else : ?>
									<img src="<?php echo esc_url($media_url); ?>" alt="<?php echo esc_attr($settings['title_text']); ?>" />
								<?php endif; ?>
							<?php endif; ?>
						</div>

						<?php if ($title_text) : ?>
							<div class="RB-menu__title" aria-hidden="true">
								<?php foreach (preg_split('//u', $title_text, -1, PREG_SPLIT_NO_EMPTY) as $letter) : ?>
									<h2><?php echo esc_html($letter); ?></h2>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
<?php
	}
}

