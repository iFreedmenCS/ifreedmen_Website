<?php
/** Default template for the iFreedmen classic theme. */
defined('ABSPATH') || exit;
get_header();
?>
<main id="primary" class="site-main container">
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php if (is_singular()) : ?>
                <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                <?php the_content(); ?>
                <?php wp_link_pages(); ?>
            <?php else : ?>
                <h2 class="entry-title"><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h2>
                <?php the_excerpt(); ?>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
    <?php if (!is_singular()) { the_posts_pagination(); } ?>
<?php else : ?>
    <p><?php esc_html_e('No content found.', 'ifreedmen-theme'); ?></p>
<?php endif; ?>
</main>
<?php get_sidebar(); get_footer(); ?>
