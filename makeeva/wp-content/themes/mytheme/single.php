<?php get_header(); ?>

<main class="main_post">
    <section class="post_item">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?><!-- Проверяет имеются ли посты, потом проходит цикл по этим постам и делает эти посты активными -->
    <div class="post_item_content">
    <!--Заголовок-->
    <h1 class="blog_item_title"><?php the_title(); ?></h1>
    <!--Контент-->
    <?php the_content();?>
    <!--Информация о посте-->
    <p>Опубликовано <?php the_time('F JS, Y'); ?></p><!-- Дата публикации в определенном формате F - название месяца, jS - день месяца, Y - год в четырехзначном формате -->
    <p>Автор: <?php the_author(); ?></p><!-- Имя автора поста -->
    </div>
    <?php endwhile; endif; ?>
    </section>
</main>

<?php get_footer(); ?>