<?php get_header(); ?>
<main>
  <p><a href="<?php echo esc_url(home_url('/')); ?>">Virginia Muiruri</a></p>
  <?php while (have_posts()) : the_post(); ?>
    <article><h1><?php the_title(); ?></h1><?php the_content(); ?></article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
