<?php
/**
 * Plugin Name: IREI Honey Stamp
 * Description: Управление декоративной печатью IREI с пчелой через Customizer (Внешний вид → Настроить). Шорткод: [honey_stamp]
 * Version: 1.0.0
 * Author: IREI
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: honey-stamp
 */

// Защита от прямого доступа
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Регистрация настроек в Customizer
 */
add_action('customize_register', 'honey_stamp_customize_register');
function honey_stamp_customize_register($wp_customize) {
    // Секция «Штамп IREI»
    $wp_customize->add_section('honey_stamp_section', array(
        'title'       => 'Штамп IREI',
        'description' => 'Настройки декоративной печати с пчелой. Используйте шорткод [honey_stamp] для вывода изображения.',
        'priority'    => 160,
    ));

    // Настройка: изображение штампа (хранится как option, не theme_mod)
    $wp_customize->add_setting('honey_stamp_image', array(
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'absint',
        'default'           => 0,
    ));

    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'honey_stamp_image', array(
        'label'       => 'Изображение печати',
        'description' => 'Загрузите изображение декоративной печати IREI с пчелой.',
        'section'     => 'honey_stamp_section',
        'mime_type'   => 'image',
        'button_labels' => array(
            'select'       => 'Выбрать изображение',
            'change'       => 'Изменить изображение',
            'remove'       => 'Удалить',
            'default'      => 'По умолчанию',
            'placeholder'  => 'Изображение не выбрано',
            'frame_title'  => 'Выберите изображение печати',
            'frame_button' => 'Выбрать',
        ),
    )));

    // Настройка: максимальная ширина
    $wp_customize->add_setting('honey_stamp_max_width', array(
        'type'              => 'option',
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'honey_stamp_sanitize_max_width',
        'default'           => '',
    ));

    $wp_customize->add_control('honey_stamp_max_width', array(
        'label'       => 'Максимальная ширина (опционально)',
        'description' => 'Например: 150px, 10rem, 80%. Оставьте пустым для размера по умолчанию.',
        'section'     => 'honey_stamp_section',
        'type'        => 'text',
        'input_attrs' => array(
            'placeholder' => 'Например: 150px',
        ),
    ));
}

/**
 * Санитизация значения максимальной ширины
 */
function honey_stamp_sanitize_max_width($value) {
    $value = trim($value);
    
    // Если пусто — разрешено
    if (empty($value)) {
        return '';
    }
    
    // Разрешаем только безопасные CSS-единицы
    if (preg_match('/^[0-9]+(\.[0-9]+)?(px|em|rem|%|vw|vh)$/i', $value)) {
        return sanitize_text_field($value);
    }
    
    return '';
}

/**
 * Шорткод [honey_stamp]
 * 
 * Атрибуты:
 *   size  - максимальная ширина (например: "150px", "10rem", "80%")
 *   class - дополнительный CSS-класс для img
 * 
 * Примеры:
 *   [honey_stamp]
 *   [honey_stamp size="200px"]
 *   [honey_stamp class="aligncenter"]
 *   [honey_stamp size="150px" class="my-custom-class"]
 */
add_shortcode('honey_stamp', 'honey_stamp_shortcode');
function honey_stamp_shortcode($atts) {
    // Получаем ID изображения из настроек
    $image_id = get_option('honey_stamp_image', 0);
    
    // Если изображение не выбрано — возвращаем пустую строку
    if (empty($image_id) || !is_numeric($image_id)) {
        return '';
    }
    
    // Парсим атрибуты шорткода
    $atts = shortcode_atts(array(
        'size'  => '',
        'class' => '',
    ), $atts, 'honey_stamp');
    
    // Получаем URL изображения
    $image_url = wp_get_attachment_image_url($image_id, 'full');
    
    if (!$image_url) {
        return '';
    }
    
    // Получаем alt-текст (используем заголовок вложения или дефолтный текст)
    $alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
    if (empty($alt_text)) {
        $alt_text = 'Печать IREI с пчелой';
    }
    
    // Определяем максимальную ширину
    $max_width = '';
    
    // Приоритет: атрибут шорткода > настройка Customizer
    if (!empty($atts['size'])) {
        $max_width = honey_stamp_sanitize_max_width($atts['size']);
    } elseif ($customizer_width = get_option('honey_stamp_max_width', '')) {
        $max_width = $customizer_width;
    }
    
    // Формируем inline-стиль
    $style = '';
    if (!empty($max_width)) {
        $style = sprintf(' style="max-width: %s; height: auto;"', esc_attr($max_width));
    }
    
    // Формируем CSS-классы
    $classes = array('honey-stamp-img');
    if (!empty($atts['class'])) {
        $classes[] = sanitize_html_class($atts['class']);
    }
    $class_attr = esc_attr(implode(' ', $classes));
    
    // Формируем HTML
    return sprintf(
        '<img src="%s" alt="%s" class="%s"%s loading="lazy" />',
        esc_url($image_url),
        esc_attr($alt_text),
        $class_attr,
        $style
    );
}

/**
 * Включаем обработку шорткодов в текстовых виджетах (для WP < 5.0 и классических виджетов)
 */
add_filter('widget_text', 'do_shortcode');

/**
 * Инлайновые стили по умолчанию для .honey-stamp-img
 * Минимальное разумное форматирование, которое можно переопределить через Additional CSS
 */
add_action('wp_head', 'honey_stamp_inline_styles', 100);
function honey_stamp_inline_styles() {
    // Выводим стили только если изображение установлено
    if (get_option('honey_stamp_image', 0)) {
        ?>
<style id="honey-stamp-inline-css">
.honey-stamp-img {
    display: inline-block;
    max-width: 150px;
    height: auto;
    vertical-align: middle;
}
</style>
        <?php
    }
}
