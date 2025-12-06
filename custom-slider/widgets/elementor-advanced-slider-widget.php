<?php
if (!defined('ABSPATH')) {
    exit;
}

// Проверяем, загружен ли Elementor
if (!class_exists('Elementor\Widget_Base')) {
    return;
}

class Elementor_Advanced_Slider_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'advanced_custom_slider';
    }

    public function get_title() {
        return 'Продвинутый слайдер';
    }

    public function get_icon() {
        return 'eicon-slides';
    }

    public function get_categories() {
        return ['general'];
    }

    // Метод для получения списка форм Contact Form 7
    private function get_cf7_forms() {
        $forms = [
            '' => '— Выберите форму —'
        ];
        
        if (function_exists('wpcf7')) {
            $cf7_forms = get_posts([
                'post_type' => 'wpcf7_contact_form',
                'numberposts' => -1,
            ]);
            
            foreach ($cf7_forms as $form) {
                $forms[$form->ID] = $form->post_title;
            }
        }
        
        return $forms;
    }

    protected function register_controls() {
        // Секция слайдов
        $this->start_controls_section(
            'slides_section',
            [
                'label' => 'Слайды',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        // Заголовок слайда
        $repeater->add_control(
            'slide_title',
            [
                'label' => 'Заголовок',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Заголовок слайда',
                'label_block' => true,
            ]
        );

        // Контент слайда
        $repeater->add_control(
            'slide_content',
            [
                'label' => 'Контент',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Текст слайда',
                'rows' => 5,
            ]
        );

        // Список
        $repeater->add_control(
            'slide_list',
            [
                'label' => 'Список (каждый пункт с новой строки)',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'placeholder' => "Пункт 1\nПункт 2\nПункт 3",
                'rows' => 3,
            ]
        );

        // Текст кнопки
        $repeater->add_control(
            'button_text',
            [
                'label' => 'Текст кнопки',
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => 'Узнать больше',
            ]
        );

        // Тип действия кнопки
        $repeater->add_control(
            'button_action_type',
            [
                'label' => 'Действие кнопки',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'link',
                'options' => [
                    'link' => 'Ссылка',
                    'popup' => 'Открыть попап',
                    'cf7' => 'Contact Form 7',
                ],
            ]
        );

        // Ссылка кнопки - показываем только для типа "link"
        $repeater->add_control(
            'button_url',
            [
                'label' => 'Ссылка кнопки',
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://example.com',
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'condition' => [
                    'button_action_type' => 'link',
                ],
            ]
        );

        // Выбор формы CF7 - показываем только для типа "cf7"
        $repeater->add_control(
            'cf7_form_id',
            [
                'label' => 'Выберите форму',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_cf7_forms(),
                'condition' => [
                    'button_action_type' => 'cf7',
                ],
            ]
        );

        // Текст около кнопки
        $repeater->add_control(
            'button_note',
            [
                'label' => 'Текст около кнопки',
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => '*Цена от 1000 руб.',
            ]
        );

        // Фоновое изображение
        $repeater->add_control(
            'background_image',
            [
                'label' => 'Фоновое изображение',
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'slides',
            [
                'label' => 'Слайды',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'slide_title' => 'Первый слайд',
                        'slide_content' => 'Описание первого слайда',
                    ],
                    [
                        'slide_title' => 'Второй слайд', 
                        'slide_content' => 'Описание второго слайда',
                    ],
                ],
                'title_field' => '{{{ slide_title }}}',
            ]
        );

        $this->end_controls_section();

        // Настройки слайдера
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => 'Настройки слайдера',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => 'Автопрокрутка',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Вкл',
                'label_off' => 'Выкл',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label' => 'Задержка автопрокрутки (мс)',
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 5000,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_arrows',
            [
                'label' => 'Показывать стрелки',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Да',
                'label_off' => 'Нет',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_dots',
            [
                'label' => 'Показывать точки навигации',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Да',
                'label_off' => 'Нет',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Слайдер
        $this->start_controls_section(
            'section_style_slider',
            [
                'label' => 'Слайдер',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'slider_height',
            [
                'label' => 'Высота слайдера',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh', 'em'],
                'range' => [
                    'px' => [
                        'min' => 200,
                        'max' => 1200,
                        'step' => 10,
                    ],
                    'vh' => [
                        'min' => 20,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 500,
                ],
                'tablet_default' => [
                    'unit' => 'px',
                    'size' => 400,
                ],
                'mobile_default' => [
                    'unit' => 'px', 
                    'size' => 300,
                ],
                'selectors' => [
                    '{{WRAPPER}} .elementor-advanced-slider' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Контент
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => 'Контент',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'content_width',
            [
                'label' => 'Ширина контента',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['%', 'px'],
                'range' => [
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 200,
                        'max' => 1200,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 60,
                ],
                'selectors' => [
                    '{{WRAPPER}} .slide-content' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'content_bg_color',
            [
                'label' => 'Цвет фона контента',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-content' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'content_padding',
            [
                'label' => 'Внутренние отступы',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .slide-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'content_border_radius',
            [
                'label' => 'Скругление углов',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .slide-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Заголовок
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => 'Заголовок',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => 'Цвет текста',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .slide-title',
            ]
        );

        $this->add_control(
            'title_text_transform',
            [
                'label' => 'Трансформация текста',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '' => 'По умолчанию',
                    'uppercase' => 'Верхний регистр',
                    'lowercase' => 'Нижний регистр',
                    'capitalize' => 'Заглавные буквы',
                ],
                'selectors' => [
                    '{{WRAPPER}} .slide-title' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_margin',
            [
                'label' => 'Внешние отступы',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .slide-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_align',
            [
                'label' => 'Выравнивание',
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => 'Слева',
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => 'По центру',
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => 'Справа',
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .slide-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Текст
        $this->start_controls_section(
            'section_style_text',
            [
                'label' => 'Основной текст',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => 'Цвет текста',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .slide-text',
            ]
        );

        $this->add_control(
            'text_line_height',
            [
                'label' => 'Межстрочный интервал',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 50,
                    ],
                    'em' => [
                        'min' => 0.1,
                        'max' => 5,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slide-text' => 'line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'text_letter_spacing',
            [
                'label' => 'Межбуквенный интервал',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => [
                        'min' => -5,
                        'max' => 20,
                    ],
                    'em' => [
                        'min' => -0.1,
                        'max' => 1,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slide-text' => 'letter-spacing: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'text_margin',
            [
                'label' => 'Внешние отступы',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .slide-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Список
        $this->start_controls_section(
            'section_style_list',
            [
                'label' => 'Список',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'list_color',
            [
                'label' => 'Цвет текста',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-list' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'list_typography',
                'selector' => '{{WRAPPER}} .slide-list',
            ]
        );

        $this->add_control(
            'list_marker_type',
            [
                'label' => 'Тип маркера',
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'default' => 'По умолчанию (✓)',
                    'custom' => 'Кастомный',
                    'none' => 'Без маркера',
                ],
                'default' => 'default',
            ]
        );

        $this->add_control(
            'list_marker_content',
            [
                'label' => 'Содержимое маркера',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '✓',
                'placeholder' => '•, ►, ❖, или текст',
                'condition' => [
                    'list_marker_type' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'list_marker_image',
            [
                'label' => 'Изображение маркера',
                'type' => \Elementor\Controls_Manager::MEDIA,
                'condition' => [
                    'list_marker_type' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'list_marker_color',
            [
                'label' => 'Цвет маркера',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-list li:before' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'list_marker_type!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'list_marker_size',
            [
                'label' => 'Размер маркера',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 30,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slide-list li:before' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'list_marker_type!' => 'none',
                ],
            ]
        );

        $this->add_control(
            'list_item_spacing',
            [
                'label' => 'Расстояние между пунктами',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slide-list li' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Кнопка
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => 'Кнопка',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('button_style_tabs');

        // Нормальное состояние
        $this->start_controls_tab(
            'button_normal_tab',
            [
                'label' => 'Нормальное',
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => 'Цвет текста',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label' => 'Цвет фона',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        // Ховер состояние
        $this->start_controls_tab(
            'button_hover_tab',
            [
                'label' => 'При наведении',
            ]
        );

        $this->add_control(
            'button_text_color_hover',
            [
                'label' => 'Цвет текста',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color_hover',
            [
                'label' => 'Цвет фона',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .slide-button',
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => 'Скругление углов',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .slide-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_padding',
            [
                'label' => 'Внутренние отступы',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .slide-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'button_margin',
            [
                'label' => 'Внешние отступы',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .slide-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Текст около кнопки
        $this->start_controls_section(
            'section_style_button_note',
            [
                'label' => 'Текст около кнопки',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_note_color',
            [
                'label' => 'Цвет текста',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .button-note' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_note_typography',
                'selector' => '{{WRAPPER}} .button-note',
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Навигация (точки)
        $this->start_controls_section(
            'section_style_dots',
            [
                'label' => 'Точки навигации',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'dots_color',
            [
                'label' => 'Цвет точек',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dots_active_color',
            [
                'label' => 'Цвет активной точки',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dots_size',
            [
                'label' => 'Размер точек',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 20,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dots_spacing',
            [
                'label' => 'Расстояние между точками',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'margin: 0 {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // СТИЛИ - Стрелки
        $this->start_controls_section(
            'section_style_arrows',
            [
                'label' => 'Стрелки навигации',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'arrows_color',
            [
                'label' => 'Цвет стрелок',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrows_size',
            [
                'label' => 'Размер стрелок',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 60,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next:after, {{WRAPPER}} .swiper-button-prev:after' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if (empty($settings['slides'])) {
            echo '<p>Добавьте слайды в настройках виджета</p>';
            return;
        }
        
        $slider_id = 'advanced-slider-' . $this->get_id();
        
        // Генерируем CSS для кастомных маркеров списка
        $custom_css = '';
        if ($settings['list_marker_type'] === 'custom' && !empty($settings['list_marker_image']['url'])) {
            $custom_css = "
            #{$slider_id} .slide-list li:before {
                content: '';
                background-image: url('{$settings['list_marker_image']['url']}');
                background-size: contain;
                background-repeat: no-repeat;
                background-position: center;
                width: 20px;
                height: 20px;
            }";
        } elseif ($settings['list_marker_type'] === 'custom' && !empty($settings['list_marker_content'])) {
            $custom_css = "
            #{$slider_id} .slide-list li:before {
                content: '{$settings['list_marker_content']}';
            }";
        } elseif ($settings['list_marker_type'] === 'none') {
            $custom_css = "
            #{$slider_id} .slide-list li:before {
                display: none;
            }
            #{$slider_id} .slide-list li {
                padding-left: 0;
            }";
        }
        
        if ($custom_css) {
            echo '<style>' . $custom_css . '</style>';
        }
        ?>
        
        <div class="elementor-advanced-slider">
            <div class="swiper" id="<?php echo esc_attr($slider_id); ?>">
                <div class="swiper-wrapper">
                    <?php foreach ($settings['slides'] as $index => $slide) : ?>
                        <?php 
                        $bg_image = !empty($slide['background_image']['url']) ? $slide['background_image']['url'] : '';
                        ?>
                        <div class="swiper-slide" <?php echo $bg_image ? 'style="background-image: url(\'' . esc_url($bg_image) . '\')"' : ''; ?>>
                            <div class="container-fluid">
                                <div class="col-xl-7 col-lg-7 col-ml-7 col-md-7 col-12 col_main">
                                    <!-- Заголовок -->
                                    <?php if (!empty($slide['slide_title'])) : ?>
                                        <div class="slide-title"><?php echo $slide['slide_title']; ?></div>
                                    <?php endif; ?>

                                    <!-- Основной контент -->
                                    <?php if (!empty($slide['slide_content'])) : ?>
                                        <div class="slide-text">
                                            <?php echo wp_kses_post(wpautop($slide['slide_content'])); ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Список -->
                                    <?php if (!empty($slide['slide_list'])) : ?>
                                        <div class="slide-list">
                                            <ul>
                                                <?php 
                                                $list_items = explode("\n", $slide['slide_list']);
                                                foreach ($list_items as $item) :
                                                    $item = trim($item);
                                                    if ($item) : ?>
                                                        <li><?php echo $item; ?></li>
                                                    <?php endif;
                                                endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Блок кнопки и текста -->
                                    <?php if (!empty($slide['button_text']) || !empty($slide['button_note'])) : ?>
                                        <div class="button-block">
                                            <!-- Кнопка -->
                                            <?php if (!empty($slide['button_text'])) : ?>
                                                <?php
                                                $button_attrs = '';
                                                $button_class = 'slide-button order-button';
                                                $button_href = '#';
                                                
                                                switch ($slide['button_action_type']) {
                                                    case 'link':
                                                        if (!empty($slide['button_url']['url'])) {
                                                            $button_href = $slide['button_url']['url'];
                                                            $button_attrs .= 'href="' . esc_url($slide['button_url']['url']) . '" ';
                                                            
                                                            if (!empty($slide['button_url']['is_external'])) {
                                                                $button_attrs .= 'target="_blank" ';
                                                            }
                                                            if (!empty($slide['button_url']['nofollow'])) {
                                                                $button_attrs .= 'rel="nofollow" ';
                                                            }
                                                        }
                                                        break;
                                                        
                                                    case 'popup':
                                                        $popup_id = 'slider-popup-' . $this->get_id() . '-' . $index;
                                                        $button_href = '#' . $popup_id;
                                                        $button_attrs .= 'href="' . $button_href . '" ';
                                                        $button_attrs .= 'data-magnificpopup=\'{"type":"inline"}\' ';
                                                        break;
                                                        
                                                    case 'cf7':
                                                        if (!empty($slide['cf7_form_id'])) {
                                                            $cf7_popup_id = 'cf7-popup-' . $this->get_id() . '-' . $index;
                                                            $button_href = '#' . $cf7_popup_id;
                                                            $button_attrs .= 'href="' . $button_href . '" ';
                                                            $button_attrs .= 'data-magnificpopup=\'{"type":"inline"}\' ';
                                                        }
                                                        break;
                                                }
                                                
                                                // Если не ссылка, добавляем role="button"
                                                if ($slide['button_action_type'] !== 'link') {
                                                    $button_attrs .= 'role="button" ';
                                                }
                                                ?>
                                                
                                                <a <?php echo $button_attrs; ?> class="<?php echo $button_class; ?>">
                                                    <span><?php echo esc_html($slide['button_text']); ?></span>
                                                </a>
                                                
                                                <!-- Скрытый контент для CF7 попапов -->
                                                <?php if ($slide['button_action_type'] === 'cf7' && !empty($slide['cf7_form_id'])) : ?>
                                                    <div id="cf7-popup-<?php echo $this->get_id() . '-' . $index; ?>" class="mfp-hide slider-cf7-popup contactform-content my-popup">
                                                        <div class="slider-cf7-form">
                                                            <?php echo do_shortcode('[contact-form-7 id="' . $slide['cf7_form_id'] . '"]'); ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <!-- Текст около кнопки -->
                                            <?php if (!empty($slide['button_note'])) : ?>
                                                <div class="button-note">
                                                    <?php echo esc_html($slide['button_note']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Навигация -->
                <?php if ($settings['show_dots'] === 'yes') : ?>
                    <div class="swiper-pagination"></div>
                <?php endif; ?>
                
                <?php if ($settings['show_arrows'] === 'yes') : ?>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                <?php endif; ?>
            </div>
        </div>



         <script>
        jQuery(document).ready(function($) {
            var sliderEl = document.getElementById('<?php echo esc_js($slider_id); ?>');
            if (sliderEl && typeof Swiper !== 'undefined') {
                var slider = new Swiper(sliderEl, {
                    loop: true,
                    <?php if ($settings['autoplay'] === 'yes') : ?>
                    autoplay: {
                        delay: <?php echo esc_js($settings['autoplay_delay']); ?>,
                    },
                    <?php endif; ?>
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                });
            }

            // Инициализация Magnific Popup для кнопок с попапами
            $('.slide-button[data-magnificpopup]').magnificPopup({
                type: 'inline',
                midClick: true,
                removalDelay: 300,
                mainClass: 'mfp-fade',
                closeBtnInside: true
            });
        });
        </script>
        
        <?php
    }
}