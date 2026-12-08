<?php
class ElementorWidgetPslzmeMarquee extends \Elementor\Widget_Base {

    public function get_name(): string {
        return 'pslzme_marquee';
    }

	/**
     * This function returns the title of the widget.
     */
    public function get_title(): string {
        return esc_html__("Pslzme Marquee Widget", "pslzme");
    }

	/**
     * This function returns the icon of the widget.
     */
    public function get_icon(): string {
        return 'eicon-animation';
    }

	/**
     * This function returns the categories of the widget.
     */
    public function get_categories(): array {
		return [ 'Pslzme' ];
	}

	/**
     * This function returns the keywords of the widget.
     */
    public function get_keywords(): array {
		return [ 'Pslzme', 'pslzme', 'Marquee', 'marquee', 'Pslzme Marquee', 'pslzme marquee' ];
	}

	/**
     * This function registers custom controls for the widget.
     */
    protected function register_controls(): void {
        $this->add_content_controls();
        $this->add_style_controls();
    }


    public function get_script_depends(): array {
        wp_register_script( 'pslzme-marquee', plugin_dir_url( __FILE__ ) . '../js/marquee/pslzme-marquee.js', array('pslzme-gsap', 'jquery', 'elementor-frontend'), null, true );
        return [ 'pslzme-marquee' ];
    }

	/**
     * This function renders the widget and outputs its content.
     * @location /public/partials/pslzme-public-elementor-pslzme-text.php'
     */
    protected function render(): void {
        $settings = $this->get_settings_for_display();

        // get the text and render it manually to apply individual shortcodes for the divider
        // $decryptionController = DecryptionController::get_instance();
        // $varsSet = $decryptionController->vars_set();
        // $content = $varsSet && !empty($settings['marquee_personalized_text']) ? $settings['marquee_personalized_text'] : $settings['marquee_unpersonalized_text'];
        // $content = $this->render_spinner_shortcode($content, $settings);
        // $this->content = $content;
        $this->add_render_attribute(
            'wrapper',
            'class',
            [
                'pslzme-marquee-widget',
                'elementor-widget-' . $this->get_name(),
            ]
        );
        $this->add_render_attribute( 'wrapper', 'data-widget_type', $this->get_name() );
        include plugin_dir_path( dirname( __FILE__ ) ) . 'partials/pslzme-public-elementor-pslzme-marquee.php';
    }


    private function add_content_controls(): void {
        $this->start_controls_section(
			'content_section_marquee_personalized',
			[
				'label' => esc_html__('Personalized Text Section', 'pslzme'),
				'tab' 	=> \Elementor\Controls_Manager::TAB_CONTENT, 
			]
		);

        $this->add_control(
			'marquee_personalized_text',
			[
				'label' => esc_html__( 'Personalized Text', 'pslzme' ),
				'type' => \Elementor\Controls_Manager::TEXT,
			]
		);

        $this->add_control(
			'marquee_personalized_text_two',
			[
				'label' => esc_html__( 'Personalized Text Two', 'pslzme' ),
				'type' => \Elementor\Controls_Manager::TEXT,
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'content_section_marquee_unpersonalized',
            [
                'label' => esc_html__('Unpersonalized Text Section', 'pslzme'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

         $this->add_control(
			'marquee_unpersonalized_text',
			[
				'label' => esc_html__( 'Unpersonalized Text', 'pslzme' ),
				'type' => \Elementor\Controls_Manager::TEXT,
			]
		);

        $this->add_control(
			'marquee_unpersonalized_text_two',
			[
				'label' => esc_html__( 'Unpersonalized Text Two', 'pslzme' ),
				'type' => \Elementor\Controls_Manager::TEXT,
			]
		);

        $this->end_controls_section();
    }

    private function add_style_controls(): void {

        $this->start_controls_section(
            'style_section_text',
            [
                'label' => esc_html__('Font Style', 'pslzme'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Text Color
        $this->add_control(
            'marque_text_color',
            [
                'label' => esc_html__('Marquee Text Color', 'pslzme'),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'marquee_background_color',
            [
                'label' => esc_html__('Marquee background Color', 'pslzme'),
                'type'  => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Typography (includes font size)
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .pslzme-marquee-item p',
            ]
        );

        $this->add_responsive_control(
            'marquee_height',
            [
                'label' => esc_html__('Marquee container height', 'pslzme'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 280, 'max' => 500 ],
                    '%'  => [ 'min' => 1, 'max' => 100 ],
                    'em' => [ 'min' => 1, 'max' => 5 ],
                    'rem'=> [ 'min' => 1, 'max' => 30 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee ' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );


        $this->add_control(
            'marquee_outline',
            [
                'label' => esc_html__('Marquee text stroke', 'pslzme'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('On', 'pslzme'),
                'label_off' => esc_html__('Off', 'pslzme'),
                'return_value' => 'yes',
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee-item' =>
                        'color: transparent; -webkit-text-stroke: var(--pslzme-marquee-stroke-width, 2px) var(--pslzme-marquee-stroke-color, #b4a0ff);',
                ],
            ]
        );

        $this->add_responsive_control(
            'marquee_stroke_width',
            [
                'label' => esc_html__('Marquee stroke width', 'pslzme'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 1, 'max' => 10 ],
                    'em' => [ 'min' => 0.1, 'max' => 5 ],
                    'rem'=> [ 'min' => 0.1, 'max' => 5 ],
                ],
                'condition' => [
                    'marquee_outline' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee-item' =>
                        '--pslzme-marquee-stroke-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'marquee_outline_color',
            [
                'label' => esc_html__( 'Marquee stroke color', 'pslzme' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#b4a0ff',
                'condition' => [
                    'marquee_outline' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee-item' =>
                        '--pslzme-marquee-stroke-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section_divider',
            [
                'label' => esc_html__('Divider Styling', 'pslzme'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'pslzme_marquee_divider',
            [
                'label' => esc_html__( 'Pslzme marquee divider', 'pslzme' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'media_types' => ['svg'],
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(), 
                ],
            ]
        );

        $this->add_responsive_control(
            'pslzme_marquee_divider_size',
            [
                'label' => esc_html__('Pslzme marquee divider size', "pslzme"),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'vh' ],
                'range' => [
					'px' => [
						'min' => 10,
						'max' => 300,
						'step' => 1,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
                    'em' => [
                        'min' => 1,
                        'max' => 19
                    ],
                    'rem' => [
                        'min' => 1,
                        'max' => 19
                    ],
                    'default' => [
                        'unit' => 'px',
                        'size' => 100,
				    ],
				],
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee-divider' =>
                        'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section_animation',
            [
                'label' => esc_html__('Animation Styling', 'pslzme'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );


        $this->add_responsive_control(
            'pslzme_marquee_animation_speed',
            [
                'label' => esc_html__('Pslzme marquee animation speed', "pslzme"),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 's', 'ms' ],
                'range' => [
					's' => [
						'min' => 1,
                        'max' => 100,
						'step' => 0.1,
					],
					'ms' => [
						'min' => 1000,
                        'max' => 100000,
                        'step' => 100,
					],
                    'default' => [
                        'unit' => 's',
                        'size' => 1,
				    ],
				],
                'selectors' => [
                    '{{WRAPPER}} .pslzme-marquee' =>
                        '--pslzme-marquee-duration: {{SIZE}}{{UNIT}};',
                ],
            ]
        );



        $this->add_control(
            'marquee_animation_direction', 
            [
                'label' => esc_html__('Marquee Animation Direction', 'pslzme'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'left' => esc_html__("Left", "pslzme"),
                    'right' => esc_html__("Right", "pslzme")
                ],
				'default' => 'left'
            ]
        );


        $this->end_controls_section();

    }

    
    /* 
    private function render_spinner_shortcode($text, $settings) {
        $divider = $settings['pslzme_marquee_divider'];
        // $size = $settings['pslzme_marquee_divider_size']['size'] ?? 100;
        // $unit = $settings['pslzme_marquee_divider_size']['unit'] ?? 'px';

        $spinner_html = '';

        if (!empty($divider['id'])) {
            $file_path = get_attached_file($divider['id']);

            if ($file_path && file_exists($file_path)) {
                $svg = file_get_contents($file_path);

                $svg = preg_replace(
                    '/<svg\b([^>]*)>/i',
                    '<svg$1 viewBox="0 0 120 120">',
                    $svg,
                    1
                );

                // Wrap SVG in a flex container to center it
                $spinner_html = sprintf(
                    '<span class="pslzme-spinner" style="display:flex;align-items:center;justify-content:center;">
                        %1$s
                    </span>',
                    $svg
                );

                // Instead of replacing inline, we append it AFTER the <p> tags
                if (preg_match_all('/(<p.*?>.*?<\/p>)/is', $text, $matches)) {
                    foreach ($matches[0] as $p_tag) {
                        // Replace the original <p> with <p> + spinner
                        $text = str_replace($p_tag, $p_tag . '[pslzme-spinner]', $text);
                    }
                } else {
                    // No <p> tags, append at the end
                    $text .= '[pslzme-spinner]';
                }
                // Now replace the shortcode with actual SVG
                $text = str_replace('[pslzme-spinner]', $spinner_html, $text);
            }
        }

        return $text;
    }
    */
}


?>