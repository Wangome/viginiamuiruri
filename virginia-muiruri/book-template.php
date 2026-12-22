<?php
/* Template Name: Soaring Above the Clouds */
$d = vm_content(vm_page_id('home'));
get_header();
?>
<?php get_template_part('site-navigation'); ?>
<main>
<section class="hero" aria-labelledby="book-title">
<div class="wrap hero-grid">
<div>
<p class="kicker">An inspiring true-life journey</p>
<h1 id="book-title"><?php echo esc_html($d['book']['title']); ?></h1>
<p class="subtitle"><?php echo esc_html($d['book']['subtitle']); ?></p>
<p>By Virginia Muiruri</p>
<p><?php echo esc_html(get_post_meta(get_the_ID(), '_vm_book_intro', true)); ?></p>
<?php vm_purchase_buttons($d['book']); ?>
<a class="story-link" href="#story">Discover the story</a>
</div>
<?php vm_photo('book-cover.jpg', 'Cover of Soaring Above the Clouds by Virginia Muiruri', 'cover'); ?>
</div>
</section>
<div class="content">
<div id="story" class="book-copy">
<?php
$show_story_art = true;
$illustrate_story = static function ($markup, $block) use (&$show_story_art) {
    if (($block['attrs']['tagName'] ?? '') !== 'section') {
        return $markup;
    }
    $classes = preg_split('/\s+/', $block['attrs']['className'] ?? '');
    $is_author = in_array('author', $classes, true);
    if (!$show_story_art && !$is_author) {
        return $markup;
    }
    $start = strpos($markup, '<section');
    $opening_end = $start === false ? false : strpos($markup, '>', $start);
    $end = strrpos($markup, '</section>');
    if ($opening_end === false || $end === false || $end < $opening_end) {
        return $markup;
    }
    if ($is_author) {
        $bio = substr($markup, $opening_end + 1, $end - $opening_end - 1);
        $bio = preg_replace('~<figure\b[^>]*class="vm-author-portrait"[^>]*>.*?</figure>~s', '', $bio);
        $bio = str_replace('[vm_author_photo]', '', $bio);
        return substr($markup, 0, $opening_end + 1) .
            '<div class="vm-author-layout"><div class="vm-author-bio">' . $bio . '</div>' .
            do_shortcode('[vm_author_photo]') . '</div>' . substr($markup, $end);
    }
    $show_story_art = false;
    ob_start();
    ?>
    <figure class="vm-story-illustration">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/mau-mau-emergency.webp')); ?>"
             alt="Illustration of three sisters walking together through the highlands of central Kenya"
             width="1000" height="1250" loading="lazy" decoding="async">
        <figcaption>AI illustration inspired by childhood during the Mau Mau Emergency.</figcaption>
    </figure>
    <?php
    $figure = ob_get_clean();
    return substr($markup, 0, $opening_end + 1) .
        '<div class="vm-story-text">' . substr($markup, $opening_end + 1, $end - $opening_end - 1) .
        '</div>' . $figure . substr($markup, $end);
};
add_filter('render_block_core/group', $illustrate_story, 10, 2);
while (have_posts()) {
    the_post();
    the_content();
}
remove_filter('render_block_core/group', $illustrate_story, 10);
?>
</div>
</div>
</main>
<footer><div class="wrap"><a href="<?php echo esc_url(home_url('/')); ?>">Back to Virginia Muiruri’s homepage</a></div></footer>
<?php get_footer(); ?>
