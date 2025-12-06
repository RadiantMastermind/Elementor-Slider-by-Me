<?php
if (!defined('ABSPATH')) {
    exit;
}

// Проверяем, загружен ли Elementor
if (!class_exists('Elementor\Widget_Base')) {
    return;
}

class Elementor_Slider_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'custom_slider';
    }

    public function get_title() {
        return 'Кастомный слайдер';
    }

    public function get_icon() {
        return 'eicon-slides';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => 'Настройки слайдера',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'count',
            [
                'label' => 'Количество слайдов',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => -1,
                'description' => '-1 для показа всех слайдов',
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => 'Сортировка',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'ASC',
                'options' => [
                    'ASC' => 'По возрастанию',
                    'DESC' => 'По убыванию',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $shortcode_atts = [
            'count' => $settings['count'],
            'order' => $settings['order'],
        ];
        
        $shortcode = '[custom_slider';
        foreach ($shortcode_atts as $key => $value) {
            $shortcode .= ' ' . $key . '="' . esc_attr($value) . '"';
        }
        $shortcode .= ']';
        
        echo do_shortcode($shortcode);
    }
}