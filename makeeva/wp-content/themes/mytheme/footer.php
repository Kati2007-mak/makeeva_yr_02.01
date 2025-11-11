<footer class="footer_section">
<!--Меню навигации-->
<!--Вывод ссылки на главную-->
<a href="<?php echo home_url();?>" class="home_link">Главная</a>
<!--Вывод остальных пунктов меню-->
<?php wp_nav_menu(array(
            'theme_location'=>'header-menu',
            'menu_class' =>'header_nav',
        ));?>
<!--Копирайт-->
<div class="footer_copyright">
  © 2025 makeevae2007@gmail.com. Все права защищены.
</div>
</footer>
<script
    src="https://code.jquery.com/jquery-3.7.1.js"
    integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUUn3QNZ0TciWLP4="
    crossorigin="anonymous">
    </script>
    <?php wp_footer()?>
    <!-- Выводит элементы в нижнюю часть страницы -->
</body>
</html>