<?php get_header() ?>
<main class="main">
<section class="content">
    <?php if (have_posts()) : while(have_posts()) : the_post(); ?>
    <div class="content_item">
    <!--Заголовок-->
    <h2 class="content_item_title"><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h2>
    <!--Информация поста-->
    <p>Опубликовано <?php the_time('F jS, Y');?></p>
    <p>Автор: <?php the_author();?>.</p>
    <p>Категория: <?php the_category(', '); ?></p>
    <!--Контент-->
    <?php the_excerpt();?>
    </div>
    <?php endwhile; else : ?>
        <p>Записи отсутствуют</p>
    <?php endif; ?>
</section>
<section class="categories">
    <!--Заголовок-->
    <h2 class="categories_title">Категории</h2>
    <!--Список рубрик-->
    <ul class="categories_list">
        <?php $args = array(
            'orderby'=>'name',
            'order'=>'ASC',
            'hide_empty'=> 0
        ); ?>
        <?php $categories = get_categories($args);?>
        <?php foreach($categories as $category)
        {
           echo '<li> <a href="'.get_category_link($category->term_id).'" title="'.sprintf(__("Просмотреть все записи в рубрике '%s'", 'your_theme'), $category->name).'">'.$category->name.'</a></li>';
        }?>
    </ul>
</section>
</main>
<?php get_footer() ?>