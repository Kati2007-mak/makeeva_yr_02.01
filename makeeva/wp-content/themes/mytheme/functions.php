<?php
function theme_files() {
     wp_register_style('theme_reset', get_template_directory_uri().'/css/reset.css', array(), filemtime(get_template_directory().'/css/reset.css')); // Регистрация стилей
    wp_register_style('theme_main', get_template_directory_uri().'/css/main.css', array('theme_reset'), filemtime(get_template_directory().'/css/main.css'));
    wp_register_script('theme_script', get_template_directory_uri().'/js/main.js', array('jquery'), filemtime(get_template_directory().'/js/main.js'), true);// Регистрация скриптов
    wp_enqueue_style('theme_reset');// Подключение стилей к сайту
    wp_enqueue_style('theme_main');
    wp_enqueue_script('theme_script'); // Подключение скриптов к сайту
}
add_action('wp_enqueue_scripts', 'theme_files', 1); // Привызывание пользовательской функции к действию
function custom_excerpt_length($length) {
    return 20;//Ограничиваем анотации первыми 20 словами
}
add_filter('excerpt_length','custom_excerpt_length', 999);// Добавляем обработчик в фильтр