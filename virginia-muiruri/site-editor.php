<?php

add_action('admin_menu', function () {
    add_theme_page('Virginia Site Setup', 'Virginia Site Setup', 'manage_options', 'vm-site-setup', function () {
        echo '<div class="wrap"><h1>Virginia Site Setup</h1>';
        if (vm_page_id('home')) {
            echo '<p>Setup is complete. Open Pages to edit Home or Soaring Above the Clouds.</p>';
        } else {
            echo '<p>Create the homepage and book page from the supplied site content. Use a fresh staging installation.</p>';
            echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
            echo '<input type="hidden" name="action" value="vm_import">';
            wp_nonce_field('vm_import');
            submit_button('Create Virginia’s pages');
            echo '</form>';
        }
        echo '</div>';
    });
});

add_action('admin_post_vm_import', function () {
    if (!current_user_can('manage_options')) wp_die('Permission denied.', '', ['response' => 403]);
    check_admin_referer('vm_import');
    if (!vm_page_id('home')) {
        if (get_option('page_on_front') || get_page_by_path('home') || get_page_by_path('books')) {
            wp_die('This installation already has a homepage or a page using Home or Books. Use a fresh staging installation.');
        }
        $created = [];
        $create = function ($title, $slug, $parent = 0, $body = '', $template = '') use (&$created) {
            $post = [
                'post_type' => 'page', 'post_status' => 'publish',
                'post_title' => $title, 'post_name' => $slug,
                'post_parent' => $parent, 'post_content' => wp_slash($body),
            ];
            if ($template) $post['page_template'] = $template;
            $id = wp_insert_post($post, true);
            if (is_wp_error($id) || !$id) {
                foreach (array_reverse($created) as $draft) wp_delete_post($draft, true);
                wp_die('The pages could not be created. Check the WordPress error log.');
            }
            $created[] = $id;
            return $id;
        };
        $home = $create('Home', 'home');
        $books = $create('Books', 'books', 0, '<!-- wp:shortcode -->[vm_book_link]<!-- /wp:shortcode -->');
        $book = $create('Soaring Above the Clouds', 'soaring-above-the-clouds', $books,
            file_get_contents(__DIR__ . '/starter-book.html'), 'book-template.php');
        update_post_meta($home, '_vm_content', wp_slash(vm_content($home)));
        update_post_meta($book, '_vm_book_intro', wp_slash(trim(file_get_contents(__DIR__ . '/starter-intro.txt'))));
        update_option('vm_site_pages', ['home' => $home, 'book' => $book]);
        update_option('page_on_front', $home);
        update_option('show_on_front', 'page');
        if (!get_option('permalink_structure')) {
            update_option('permalink_structure', '/%postname%/');
            flush_rewrite_rules();
        }
    }
    wp_safe_redirect(admin_url('themes.php?page=vm-site-setup'));
    exit;
});

add_shortcode('vm_book_link', function () {
    $book = vm_page_id('book');
    return $book ? '<a href="' . esc_url(get_permalink($book)) . '">Soaring Above the Clouds</a>' : '';
});

function vm_editor_fields() {
    return [
        'bio' => ['tagline' => 'Homepage tagline', 'quote' => 'Biography quote', 'para1' => 'Biography paragraph 1', 'para2' => 'Biography paragraph 2', 'para3' => 'Biography paragraph 3'],
        'book' => ['title' => 'Book title', 'subtitle' => 'Book subtitle', 'description' => 'Homepage book description', 'link_amazon' => 'Amazon URL', 'link_kenya' => 'Nuria URL'],
        'ministry' => ['message' => 'Ministry message', 'verse' => 'Bible verse', 'verse_ref' => 'Verse reference'],
        'contact' => ['phone' => 'Phone', 'email' => 'Public email', 'location' => 'Location', 'enquiry_email' => 'Contact form inbox'],
        'social' => ['youtube' => 'YouTube URL', 'facebook' => 'Facebook URL', 'tiktok' => 'TikTok URL'],
    ];
}

add_action('add_meta_boxes_page', function ($post) {
    if ($post->ID === vm_page_id('home')) {
        add_meta_box('vm_home_content', 'Virginia Homepage Content', 'vm_render_home_editor', 'page', 'normal', 'high');
    }
    if ($post->ID === vm_page_id('book')) {
        add_meta_box('vm_book_intro', 'Book Page Introduction', function ($page) {
            wp_nonce_field('vm_edit', 'vm_nonce');
            echo '<label for="vm-book-intro">Introductory paragraph</label>';
            echo '<textarea id="vm-book-intro" name="vm_book_intro" class="widefat" rows="4">' .
                esc_textarea(get_post_meta($page->ID, '_vm_book_intro', true)) . '</textarea>';
        }, 'page', 'normal', 'high');
    }
});

function vm_render_home_editor($post) {
    wp_nonce_field('vm_edit', 'vm_nonce');
    $d = vm_content($post->ID);
    foreach (vm_editor_fields() as $section => $fields) {
        echo '<h3>' . esc_html(ucfirst($section)) . '</h3>';
        foreach ($fields as $key => $label) {
            $id = 'vm-' . $section . '-' . $key;
            printf('<p><label for="%s">%s</label><textarea id="%s" name="vm_content[%s][%s]" rows="%d" class="widefat">%s</textarea></p>',
                esc_attr($id), esc_html($label), esc_attr($id), esc_attr($section), esc_attr($key),
                strlen($d[$section][$key]) > 90 && strpos($label, 'URL') === false ? 4 : 1,
                esc_textarea($d[$section][$key]));
        }
    }
    echo '<h3>Music</h3><p><label for="vm-songs">Enter one song per line, with the YouTube ID followed by a pipe and the song title.</label></p>';
    $lines = [];
    foreach ($d['songs'] as $song) $lines[] = $song['youtube_id'] . ' | ' . $song['title'];
    echo '<textarea id="vm-songs" name="vm_songs" class="widefat" rows="12">' .
        esc_textarea(implode("\n", $lines)) . '</textarea>';
}

add_action('save_post_page', function ($id) {
    if (wp_is_post_revision($id) || wp_is_post_autosave($id) || !current_user_can('edit_post', $id) ||
        !isset($_POST['vm_nonce']) || !is_string($_POST['vm_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['vm_nonce'])), 'vm_edit')) return;
    if ($id === vm_page_id('book') && isset($_POST['vm_book_intro']) && is_string($_POST['vm_book_intro'])) {
        update_post_meta($id, '_vm_book_intro', wp_slash(sanitize_textarea_field(wp_unslash($_POST['vm_book_intro']))));
        return;
    }
    if ($id !== vm_page_id('home') || !isset($_POST['vm_content']) || !is_array($_POST['vm_content'])) return;
    $input = wp_unslash($_POST['vm_content']);
    $d = vm_content($id);
    foreach (vm_editor_fields() as $section => $fields) {
        foreach ($fields as $key => $label) {
            $value = $input[$section][$key] ?? null;
            if (!is_string($value)) continue;
            if ($section === 'book' && strpos($key, 'link_') === 0) {
                $url = vm_purchase_url($value);
                if ($url !== '') $d[$section][$key] = $url;
            } elseif ($section === 'social') {
                $url = esc_url_raw(trim($value), ['http', 'https']);
                if (wp_parse_url($url, PHP_URL_HOST)) $d[$section][$key] = $url;
            } elseif ($section === 'contact' && in_array($key, ['email', 'enquiry_email'], true)) {
                if (is_email(trim($value))) $d[$section][$key] = sanitize_email(trim($value));
            } else {
                $d[$section][$key] = sanitize_textarea_field($value);
            }
        }
    }
    if (isset($_POST['vm_songs']) && is_string($_POST['vm_songs'])) {
        $songs = [];
        $valid = true;
        foreach (preg_split('/\R/', trim(wp_unslash($_POST['vm_songs']))) as $line) {
            if (trim($line) === '') continue;
            $parts = array_map('trim', explode('|', $line, 2));
            if (count($parts) !== 2 || !preg_match('/^[A-Za-z0-9_-]{11}$/D', $parts[0]) || $parts[1] === '') {
                $valid = false;
                break;
            }
            $songs[] = ['num' => count($songs) + 1, 'title' => sanitize_text_field($parts[1]), 'youtube_id' => $parts[0]];
        }
        if ($valid) $d['songs'] = $songs;
    }
    update_post_meta($id, '_vm_content', wp_slash($d));
});
