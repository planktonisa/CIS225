<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<div class="content-wrap">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                <div class="entry-content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
        <?php the_posts_navigation(); ?>
    <?php else : ?>
        <h1 class="entry-title"><?php esc_html_e('Nothing here yet', 'lilac-tool-library'); ?></h1>
        <p><?php esc_html_e('Add a page or post in the WordPress dashboard to get started.', 'lilac-tool-library'); ?></p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>
