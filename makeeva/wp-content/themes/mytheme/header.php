<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri()?>/style.css?v=<?php echo time();?>">
    <?php wp_head()?><!-- Вывод элементов в секции <head> -->
</head>
<body >
    <header class="header_section">
        <!--Логотип-->
        <img Class="header_logo" src="<?php echo get_template_directory_uri();?>/image/images.png" alt="log">
        <!--Меню навигации-->
        <!--Вывод ссылки на главную-->
        <a href="<?php echo home_url()?>">Главная</a>
        <!--Вывод остальных пунктов меню-->
        <?php wp_nav_menu(array(
            'theme_location'=>'header-menu',
            'menu_class' =>'header_nav',
        ));?><!-- Отображение меню -->
        <!--Форма поиска-->
        <?php get_search_form();?> <!-- Выводит html-код формы на сайт -->
    </header>
    </body>
    </html>