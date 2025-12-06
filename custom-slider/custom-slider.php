<?php
/**
 * Plugin Name: Custom Slider
 * Description: Кастомный слайдер с сортировкой и отдельными файлами
 * Version: 1.2
 */

if (!defined('ABSPATH')) {
    exit;
}

// Проверяем, не объявлен ли класс уже
if (!class_exists('Custom_Slider_Plugin')) {

class Custom_Slider_Plugin {
    
    public function __construct() {
        add_action('init', array($this, 'register_slider_post_type'));
        add_action('add_meta_boxes', array($this, 'add_slider_meta_boxes'));
        add_action('save_post', array($this, 'save_slider_meta'));
        add_shortcode('custom_slider', array($this, 'slider_shortcode'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_assets'));
        
        // Сортировка слайдов
        add_filter('manage_slider_posts_columns', array($this, 'add_sort_column'));
        add_action('manage_slider_posts_custom_column', array($this, 'display_sort_column'), 10, 2);
        add_action('wp_ajax_update_slider_order', array($this, 'update_slider_order'));
        add_action('pre_get_posts', array($this, 'custom_slider_order'));
        
        // Elementor виджеты - только если Elementor активен
        add_action('elementor/init', array($this, 'init_elementor_widgets'));
    }
    
    public function register_slider_post_type() {
        register_post_type('slider', array(
            'labels' => array(
                'name' => 'Слайды',
                'singular_name' => 'Слайд',
                'add_new' => 'Добавить слайд',
                'add_new_item' => 'Добавить новый слайд',
                'edit_item' => 'Редактировать слайд',
                'new_item' => 'Новый слайд',
                'view_item' => 'Просмотреть слайд',
                'search_items' => 'Поиск слайдов',
                'not_found' => 'Слайды не найдены',
                'not_found_in_trash' => 'Слайды в корзине не найдены'
            ),
            'public' => true,
            'has_archive' => false,
            'show_ui' => true,
            'show_in_menu' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_icon' => 'dashicons-images-alt2',
            'menu_position' => 20
        ));
    }
    
    // Добавляем колонку для сортировки
    public function add_sort_column($columns) {
        $new_columns = array();
        foreach ($columns as $key => $value) {
            $new_columns[$key] = $value;
            if ($key == 'title') {
                $new_columns['slider_order'] = 'Порядок';
            }
        }
        return $new_columns;
    }
    
    public function display_sort_column($column, $post_id) {
        if ($column == 'slider_order') {
            $order = get_post_meta($post_id, '_slider_order', true);
            if (empty($order)) {
                $order = 0;
                update_post_meta($post_id, '_slider_order', $order);
            }
            echo '<input type="number" value="' . esc_attr($order) . '" class="slider-order-input" data-post-id="' . $post_id . '" style="width: 60px;">';
        }
    }
    
    public function update_slider_order() {
        if (!current_user_can('edit_posts') || !isset($_POST['post_id']) || !isset($_POST['order'])) {
            wp_send_json_error('Unauthorized');
        }
        
        $post_id = intval($_POST['post_id']);
        $order = intval($_POST['order']);
        
        $result = update_post_meta($post_id, '_slider_order', $order);
        
        if ($result) {
            wp_send_json_success('Order updated');
        } else {
            wp_send_json_error('Update failed');
        }
    }
    
    // Сортируем слайды по нашему полю
    public function custom_slider_order($query) {
        if (!is_admin() && $query->is_main_query() && $query->get('post_type') == 'slider') {
            $query->set('meta_key', '_slider_order');
            $query->set('orderby', 'meta_value_num');
            $query->set('order', 'ASC');
        }
        
        // В админке тоже сортируем по порядку
        if (is_admin() && $query->get('post_type') == 'slider') {
            if (!isset($_GET['orderby'])) {
                $query->set('meta_key', '_slider_order');
                $query->set('orderby', 'meta_value_num');
                $query->set('order', 'ASC');
            }
        }
    }
    
    public function add_slider_meta_boxes() {
        add_meta_box(
            'slider_fields',
            'Дополнительные поля слайда',
            array($this, 'render_slider_meta_box'),
            'slider',
            'normal',
            'high'
        );
    }
    
    public function render_slider_meta_box($post) {
        wp_nonce_field('slider_meta_nonce', 'slider_meta_nonce');
        
        $button_text = get_post_meta($post->ID, '_button_text', true);
        $button_url = get_post_meta($post->ID, '_button_url', true);
        $button_attributes = get_post_meta($post->ID, '_button_attributes', true);
        $custom_list = get_post_meta($post->ID, '_custom_list', true);
        $background_image_id = get_post_meta($post->ID, '_background_image_id', true);
        $slider_order = get_post_meta($post->ID, '_slider_order', true);
        $button_note = get_post_meta($post->ID, '_button_note', true);
        
        if (empty($slider_order)) {
            $slider_order = 0;
        }
        
        $background_image_url = $background_image_id ? wp_get_attachment_url($background_image_id) : '';
        
        ?>
        <div style="display: grid; gap: 15px; padding: 10px 0;">
            <!-- Поле порядка -->
            <div>
                <label for="slider_order" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Порядок слайда (число):
                </label>
                <input 
                    type="number" 
                    id="slider_order" 
                    name="slider_order" 
                    value="<?php echo esc_attr($slider_order); ?>" 
                    style="width: 100px; padding: 8px;" 
                    min="0"
                />
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">
                    Чем меньше число, тем выше слайд в списке. Можно менять и в списке слайдов.
                </p>
            </div>
            
            <!-- Список -->
            <div>
                <label for="custom_list" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Список (каждый пункт с новой строки):
                </label>
                <textarea 
                    id="custom_list" 
                    name="custom_list" 
                    rows="5" 
                    style="width: 100%; padding: 8px;" 
                    placeholder="Пункт 1&#10;Пункт 2&#10;Пункт 3"
                ><?php echo esc_textarea($custom_list); ?></textarea>
            </div>
            
            <!-- Текст кнопки -->
            <div>
                <label for="button_text" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Текст кнопки:
                </label>
                <input 
                    type="text" 
                    id="button_text" 
                    name="button_text" 
                    value="<?php echo esc_attr($button_text); ?>" 
                    style="width: 100%; padding: 8px;" 
                    placeholder="Например: Узнать больше"
                />
            </div>
            
            <!-- Ссылка кнопки -->
            <div>
                <label for="button_url" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Ссылка кнопки:
                </label>
                <input 
                    type="text" 
                    id="button_url" 
                    name="button_url" 
                    value="<?php echo esc_attr($button_url); ?>" 
                    style="width: 100%; padding: 8px;" 
                    placeholder="https://example.com или #modal"
                />
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">
                    Можно вставить: https://site.com, #modal, tel:+79999999999
                </p>
            </div>
            
            <!-- Атрибуты кнопки -->
            <div>
                <label for="button_attributes" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Дополнительные атрибуты кнопки:
                </label>
                <textarea 
                    id="button_attributes" 
                    name="button_attributes" 
                    rows="3" 
                    style="width: 100%; padding: 8px;" 
                    placeholder='target="_blank" rel="noopener" data-modal="true" onclick="openModal()"'
                ><?php echo esc_textarea($button_attributes); ?></textarea>
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">
                    Дополнительные HTML атрибуты: target="_blank", data-attributes, onclick и т.д.
                </p>
            </div>
            
            <!-- Текст около кнопки -->
            <div>
                <label for="button_note" style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Текст около кнопки:
                </label>
                <input 
                    type="text" 
                    id="button_note" 
                    name="button_note" 
                    value="<?php echo esc_attr($button_note); ?>" 
                    style="width: 100%; padding: 8px;" 
                    placeholder="Например: *Цена от 1000 руб."
                />
                <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">
                    Этот текст будет отображаться рядом с кнопкой
                </p>
            </div>
            
            <!-- Фоновое изображение -->
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">
                    Фоновое изображение:
                </label>
                
                <div style="display: flex; gap: 10px; align-items: flex-start;">
                    <input 
                        type="hidden" 
                        id="background_image_id" 
                        name="background_image_id" 
                        value="<?php echo esc_attr($background_image_id); ?>" 
                    />
                    
                    <div id="background_image_preview" style="width: 150px; min-height: 100px; border: 2px dashed #ccc; display: flex; align-items: center; justify-content: center; background: #f9f9f9;">
                        <?php if ($background_image_url) : ?>
                            <img src="<?php echo esc_url($background_image_url); ?>" style="max-width: 100%; max-height: 100px;" alt="Preview">
                        <?php else : ?>
                            <span style="color: #666;">Изображение не выбрано</span>
                        <?php endif; ?>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 5px;">
                        <button type="button" class="button" id="upload_background_image">
                            <?php echo $background_image_url ? 'Изменить изображение' : 'Выбрать изображение'; ?>
                        </button>
                        <button type="button" class="button" id="remove_background_image" 
                            <?php echo !$background_image_url ? 'style="display: none;"' : ''; ?>>
                            Удалить изображение
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            var frame;
            
            $('#upload_background_image').on('click', function(e) {
                e.preventDefault();
                
                if (frame) {
                    frame.open();
                    return;
                }
                
                frame = wp.media({
                    title: 'Выберите фоновое изображение',
                    button: { text: 'Использовать это изображение' },
                    multiple: false
                });
                
                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#background_image_id').val(attachment.id);
                    $('#background_image_preview').html('<img src="' + attachment.url + '" style="max-width: 100%; max-height: 100px;" alt="Preview">');
                    $('#upload_background_image').text('Изменить изображение');
                    $('#remove_background_image').show();
                });
                
                frame.open();
            });
            
            $('#remove_background_image').on('click', function(e) {
                e.preventDefault();
                $('#background_image_id').val('');
                $('#background_image_preview').html('<span style="color: #666;">Изображение не выбрано</span>');
                $('#upload_background_image').text('Выбрать изображение');
                $(this).hide();
            });

            // Сортировка в списке слайдов
            $('.slider-order-input').on('change', function() {
                var $input = $(this);
                var postId = $input.data('post-id');
                var newOrder = $input.val();
                
                // Показываем индикатор загрузки
                $input.prop('disabled', true);
                
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'update_slider_order',
                        post_id: postId,
                        order: newOrder
                    },
                    success: function(response) {
                        $input.prop('disabled', false);
                        if (response.success) {
                            // Перезагружаем страницу чтобы увидеть новый порядок
                            location.reload();
                        } else {
                            alert('Ошибка обновления порядка');
                        }
                    },
                    error: function() {
                        $input.prop('disabled', false);
                        alert('Ошибка соединения');
                    }
                });
            });
        });
        </script>
        <?php
    }
    
    public function admin_enqueue_assets($hook) {
        if ('edit.php' !== $hook && 'post.php' !== $hook && 'post-new.php' !== $hook) {
            return;
        }
        
        $screen = get_current_screen();
        if ($screen && $screen->post_type === 'slider') {
            wp_enqueue_media();
            wp_enqueue_script('jquery');
            
            // Добавляем скрипт для AJAX обновления порядка
            if ('edit.php' === $hook) {
                wp_add_inline_script('jquery', '
                    jQuery(document).ready(function($) {
                        // Обработка изменения порядка в списке
                        $(".slider-order-input").on("change", function() {
                            var $input = $(this);
                            var postId = $input.data("post-id");
                            var newOrder = $input.val();
                            
                            // Показываем индикатор загрузки
                            $input.prop("disabled", true);
                            
                            $.ajax({
                                url: "' . admin_url('admin-ajax.php') . '",
                                type: "POST",
                                data: {
                                    action: "update_slider_order",
                                    post_id: postId,
                                    order: newOrder
                                },
                                success: function(response) {
                                    $input.prop("disabled", false);
                                    if (response.success) {
                                        // Перезагружаем страницу чтобы увидеть новый порядок
                                        location.reload();
                                    } else {
                                        alert("Ошибка обновления порядка");
                                    }
                                },
                                error: function() {
                                    $input.prop("disabled", false);
                                    alert("Ошибка соединения");
                                }
                            });
                        });
                    });
                ');
            }
        }
    }
    
    public function save_slider_meta($post_id) {
        if (!isset($_POST['slider_meta_nonce']) || 
            !wp_verify_nonce($_POST['slider_meta_nonce'], 'slider_meta_nonce') ||
            defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ||
            !current_user_can('edit_post', $post_id)) {
            return;
        }
        
        $fields = array(
            'button_text' => '_button_text',
            'button_url' => '_button_url',
            'button_attributes' => '_button_attributes',
            'custom_list' => '_custom_list',
            'background_image_id' => '_background_image_id',
            'slider_order' => '_slider_order',
            'button_note' => '_button_note'
        );
        
        foreach ($fields as $field => $meta_key) {
            if (isset($_POST[$field])) {
                if ($field === 'background_image_id' || $field === 'slider_order') {
                    $value = intval($_POST[$field]);
                } elseif ($field === 'custom_list' || $field === 'button_attributes') {
                    // Для списка и атрибутов кнопки используем sanitize_textarea_field
                    $value = sanitize_textarea_field($_POST[$field]);
                } else {
                    $value = sanitize_text_field($_POST[$field]);
                }
                update_post_meta($post_id, $meta_key, $value);
            }
        }
        
        // Автоматически устанавливаем порядок для новых слайдов
        if (!get_post_meta($post_id, '_slider_order', true) && empty($_POST['slider_order'])) {
            global $wpdb;
            $max_order = $wpdb->get_var("
                SELECT MAX(CAST(meta_value AS UNSIGNED)) 
                FROM $wpdb->postmeta 
                WHERE meta_key = '_slider_order'
            ");
            $new_order = $max_order ? $max_order + 1 : 0;
            update_post_meta($post_id, '_slider_order', $new_order);
        }
    }
    
    public function enqueue_assets() {
        // Swiper
        wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
        wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
        
        // Наши файлы
        wp_enqueue_style('custom-slider-css', plugin_dir_url(__FILE__) . 'assets/css/slider.css');
        wp_enqueue_script('custom-slider-js', plugin_dir_url(__FILE__) . 'assets/js/slider.js', array('swiper-js'), '1.0', true);
    }
    
    // Elementor функции
    public function init_elementor_widgets() {
        // Проверяем, существует ли класс Elementor
        if (!did_action('elementor/loaded')) {
            return;
        }
        
        // Регистрируем виджеты
        add_action('elementor/widgets/register', array($this, 'register_elementor_widgets'));
        add_action('elementor/frontend/after_enqueue_styles', array($this, 'enqueue_elementor_styles'));
        add_action('elementor/frontend/after_register_scripts', array($this, 'enqueue_elementor_scripts'));
    }
    
    public function register_elementor_widgets($widgets_manager) {
        // Простой виджет
        if (file_exists(plugin_dir_path(__FILE__) . 'widgets/elementor-slider-widget.php')) {
            require_once plugin_dir_path(__FILE__) . 'widgets/elementor-slider-widget.php';
            $widgets_manager->register(new Elementor_Slider_Widget());
        }
        
        // Продвинутый виджет
        if (file_exists(plugin_dir_path(__FILE__) . 'widgets/elementor-advanced-slider-widget.php')) {
            require_once plugin_dir_path(__FILE__) . 'widgets/elementor-advanced-slider-widget.php';
            $widgets_manager->register(new Elementor_Advanced_Slider_Widget());
        }
    }
    
    public function enqueue_elementor_styles() {
        wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
        wp_enqueue_style('custom-slider-css', plugin_dir_url(__FILE__) . 'assets/css/slider.css');
    }
    
    public function enqueue_elementor_scripts() {
        wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    }
    
    public function slider_shortcode($atts) {
        $atts = shortcode_atts(array(
            'count' => -1,
            'orderby' => 'meta_value_num',
            'order' => 'ASC'
        ), $atts);
        
        $args = array(
            'post_type' => 'slider',
            'posts_per_page' => intval($atts['count']),
            'meta_key' => '_slider_order',
            'orderby' => $atts['orderby'],
            'order' => $atts['order'],
            'post_status' => 'publish'
        );
        
        $slides = new WP_Query($args);
        
        if (!$slides->have_posts()) {
            return '<!-- Слайды не найдены -->';
        }
        
        // Подключаем шаблон
        ob_start();
        include plugin_dir_path(__FILE__) . 'templates/slider-template.php';
        return ob_get_clean();
    }
}

} // end class_exists check

// Инициализация плагина
function init_custom_slider_plugin() {
    new Custom_Slider_Plugin();
}
add_action('plugins_loaded', 'init_custom_slider_plugin');