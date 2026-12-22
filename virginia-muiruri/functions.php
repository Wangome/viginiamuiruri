<?php

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
});

function vm_page_id($key) {
    $pages = get_option('vm_site_pages', []);
    return (int) ($pages[$key] ?? 0);
}

function vm_content($id) {
    $defaults = json_decode(file_get_contents(__DIR__ . '/starter.json'), true);
    $saved = get_post_meta($id, '_vm_content', true);
    $content = $defaults;
    if (is_array($saved)) {
        foreach ($defaults as $section => $values) {
            if (isset($saved[$section]) && is_array($saved[$section])) {
                $content[$section] = $section === 'songs'
                    ? $saved[$section] : array_replace($values, $saved[$section]);
            }
        }
    }
    foreach (['link_amazon', 'link_kenya'] as $key) {
        $url = vm_purchase_url($content['book'][$key]);
        if ($key === 'link_amazon' && preg_match('~^https?://(?:www\.)?amazon\.com/dp/B0GZ8289QP(?:[/?#]|$)~i', $url)) {
            $url = '';
        }
        $content['book'][$key] = $url ?: $defaults['book'][$key];
    }
    return $content;
}

function vm_purchase_url($value) {
    if (!is_string($value)) return '';
    $url = trim($value);
    $parts = wp_parse_url($url);
    if (empty($parts['host']) || !in_array(strtolower($parts['scheme'] ?? ''), ['https', 'http'], true)) return '';
    return esc_url_raw($url, ['https', 'http']);
}

function vm_photo($name, $alt, $class = '') {
    printf('<img src="%s" alt="%s" class="%s">',
        esc_url(get_theme_file_uri('assets/' . $name)), esc_attr($alt), esc_attr($class));
}

function vm_purchase_buttons($book) {
    echo '<div class="buttons">';
    foreach (['link_kenya' => ['nuria', 'Buy on Nuria (Kenya)'], 'link_amazon' => ['amazon', 'Buy on Amazon']] as $key => $button) {
        if ($book[$key]) {
            printf('<a class="buy %s" href="%s" target="_blank" rel="noopener">%s</a>',
                esc_attr($button[0]), esc_url($book[$key], ['https', 'http']), esc_html($button[1]));
        }
    }
    echo '</div>';
}

add_action('wp_enqueue_scripts', function () {
    if (is_page_template('book-template.php')) {
        wp_enqueue_style('vm-book', get_theme_file_uri('assets/book.css'), [], '1.0.5');
    } elseif (is_front_page()) {
        wp_enqueue_style('vm-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap', [], null);
        wp_enqueue_style('vm-home', get_theme_file_uri('assets/home.css'), ['vm-fonts'], '1.0.8');
        wp_enqueue_script('vm-home', get_theme_file_uri('assets/home.js'), [], '1.0.8', true);
        $d = vm_content(get_queried_object_id());
        $songs = array_map(function ($song) {
            return ['num' => $song['num'], 'title' => $song['title'], 'id' => $song['youtube_id']];
        }, $d['songs']);
        wp_localize_script('vm-home', 'vmHome', [
            'songs' => $songs,
            'contactUrl' => admin_url('admin-ajax.php?action=vm_contact'),
            'nonce' => wp_create_nonce('vm_contact'),
        ]);
    }
});

add_action('wp_head', function () {
    if (is_page_template('book-template.php')) {
        $d = vm_content(vm_page_id('home'));
        $title = $d['book']['title'] . ' by Virginia Muiruri';
        $description = get_post_meta(get_queried_object_id(), '_vm_book_intro', true);
        printf('<meta property="og:image" content="%s">' . "\n",
            esc_url(get_theme_file_uri('assets/book-cover.jpg')));
    } elseif (is_front_page()) {
        $title = 'Virginia Muiruri | Gospel Artist & Author';
        $description = 'Virginia Muiruri — Gospel Artist, Author & Speaker. A life of faith, resilience and love.';
    } else {
        return;
    }
    printf('<meta name="description" content="%s">' . "\n", esc_attr($description));
    printf('<meta property="og:title" content="%s">' . "\n", esc_attr($title));
    printf('<meta property="og:description" content="%s">' . "\n", esc_attr($description));
    printf('<meta property="og:url" content="%s">' . "\n", esc_url(get_permalink()));
    echo '<meta property="og:type" content="website">' . "\n";
});

add_action('wp_ajax_vm_contact', 'vm_contact');
add_action('wp_ajax_nopriv_vm_contact', 'vm_contact');
function vm_contact() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_SERVER['HTTP_X_VM_NONCE'] ?? '')), 'vm_contact')) {
        wp_send_json(['success' => false, 'message' => 'Refresh the page and try again.'], 403);
    }
    $raw = file_get_contents('php://input', false, null, 0, 16001);
    $payload = is_string($raw) && strlen($raw) <= 16000 ? json_decode($raw, true) : null;
    if (!is_array($payload)) {
        wp_send_json(['success' => false, 'message' => 'Invalid message.'], 400);
    }
    if (!empty($payload['website'])) {
        wp_send_json(['success' => true, 'message' => 'Thank you for contacting Virginia.']);
    }
    foreach (['name', 'email', 'message'] as $key) {
        if (!isset($payload[$key]) || !is_string($payload[$key])) {
            wp_send_json(['success' => false, 'message' => 'Please complete all fields.'], 422);
        }
    }
    $name = sanitize_text_field($payload['name']);
    $email = sanitize_email($payload['email']);
    $message = sanitize_textarea_field($payload['message']);
    if (!$name || !is_email($email) || !$message || strlen($name) > 400 || strlen($email) > 200 || strlen($message) > 8000) {
        wp_send_json(['success' => false, 'message' => 'Enter a valid name, email and message.'], 422);
    }
    $key = 'vm_contact_' . substr(hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', wp_salt()), 0, 32);
    $count = (int) get_transient($key);
    if ($count >= 5) {
        wp_send_json(['success' => false, 'message' => 'Too many requests. Please try again later.'], 429);
    }
    set_transient($key, $count + 1, HOUR_IN_SECONDS);
    $d = vm_content(vm_page_id('home'));
    $recipient = sanitize_email($d['contact']['enquiry_email']);
    if (!$recipient || !vm_send_contact_email($recipient, 'New enquiry for Virginia Muiruri',
        "Name: {$name}\nEmail: {$email}\n\n{$message}", $email)) {
        wp_send_json(['success' => false, 'message' => 'The message could not be submitted. Please use the email link.'], 503);
    }
    vm_send_contact_email($email, 'Thank you for contacting Virginia Muiruri',
        "Thank you for reaching out. Your message was submitted and Virginia will be in touch.\n\nVirginia Muiruri",
        $recipient);
    wp_send_json(['success' => true, 'message' => 'Thank you. Your message was submitted.']);
}

function vm_send_contact_email($recipient, $subject, $message, $reply_to) {
    $sender_address = static function () { return 'info@virginiamuiruri.com'; };
    $sender_name = static function () { return 'Virginia Muiruri'; };

    add_filter('wp_mail_from', $sender_address, PHP_INT_MAX);
    add_filter('wp_mail_from_name', $sender_name, PHP_INT_MAX);
    try {
        return wp_mail($recipient, $subject, $message, [
            'From: Virginia Muiruri <info@virginiamuiruri.com>',
            'Reply-To: ' . $reply_to,
        ]);
    } finally {
        remove_filter('wp_mail_from', $sender_address, PHP_INT_MAX);
        remove_filter('wp_mail_from_name', $sender_name, PHP_INT_MAX);
    }
}

add_shortcode('vm_author_photo', function () {
    return '<figure class="vm-author-portrait"><img src="' .
        esc_url(get_theme_file_uri('assets/virginia-muiruri.jpg')) .
        '" alt="Virginia Muiruri" loading="lazy" decoding="async"></figure>';
});

add_shortcode('vm_book_offer', function () {
    ob_start();
    ?>
    <section><div class="purchase">
      <h2>Get Your Copy</h2>
      <p>Explore Kenya’s history through Virginia’s memories and share her story with someone who needs encouragement.</p>
      <?php vm_purchase_buttons(vm_content(vm_page_id('home'))['book']); ?>
    </div></section>
    <?php
    return ob_get_clean();
});

require_once __DIR__ . '/site-editor.php';
