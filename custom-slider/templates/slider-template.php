<?php
/**
 * Шаблон слайдера
 */
?>

<div class="custom-slider">
    <div class="swiper">
        <div class="swiper-wrapper">
            <?php while ($slides->have_posts()) : $slides->the_post(); ?>
                <?php
                // Получаем данные
                $button_text = get_post_meta(get_the_ID(), '_button_text', true);
                $button_url = get_post_meta(get_the_ID(), '_button_url', true);
                $button_attributes = get_post_meta(get_the_ID(), '_button_attributes', true);
                $custom_list = get_post_meta(get_the_ID(), '_custom_list', true);
                $background_image_id = get_post_meta(get_the_ID(), '_background_image_id', true);
                $slider_order = get_post_meta(get_the_ID(), '_slider_order', true);
                $button_note = get_post_meta(get_the_ID(), '_button_note', true);
                
                // URL фонового изображения
                $background_image_url = '';
                if ($background_image_id) {
                    $background_image_url = wp_get_attachment_url($background_image_id);
                } elseif (has_post_thumbnail()) {
                    $background_image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                }
                ?>
                
                <div class="swiper-slide" <?php echo $background_image_url ? 'style="background-image: url(' . esc_url($background_image_url) . ')"' : ''; ?>>
                   
                    <div class="container-fluid">
                        <div class="col-xl-7 col-lg-7 col-ml-7 col-md-7 col-12 col_main">
                            <!-- Заголовок -->
                            <div class="slide-title"><?php the_title(); ?></div>

                            <!-- Основной контент -->
                            <div class="slide-text">
                                <?php the_content(); ?>
                            </div>

                            <!-- Список -->
                            <?php if ($custom_list) : ?>
                                <div class="slide-list">
                                    <ul>
                                        <?php 
                                            $list_items = explode("\n", $custom_list);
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
                            <div class="button-block">
                                <!-- Кнопка -->
                                <?php if ($button_text) : ?>
                                    <?php
                                    $button_attrs = '';
                                    
                                    // Добавляем href если есть ссылка
                                    if ($button_url) {
                                        $button_attrs .= 'href="' . esc_url($button_url) . '" ';
                                    }
                                    
                                    // Добавляем дополнительные атрибуты
                                    if ($button_attributes) {
                                        $button_attrs .= $button_attributes . ' ';
                                    }
                                    
                                    // Если нет href, добавляем role="button" для доступности
                                    if (!$button_url) {
                                        $button_attrs .= 'role="button" ';
                                    }
                                    ?>
                                    
                                    <a <?php echo trim($button_attrs); ?> class="slide-button order-button">
                                        <span><?php echo esc_html($button_text); ?></span>
                                    </a>
                                <?php endif; ?>

                                <!-- Текст около кнопки -->
                                <?php if ($button_note) : ?>
                                    <div class="button-note">
                                        <?php echo esc_html($button_note); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Навигация -->
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</div>

<?php wp_reset_postdata(); ?>