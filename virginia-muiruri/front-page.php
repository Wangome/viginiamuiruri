<?php
$d = vm_content(get_queried_object_id());
$publicEmail = sanitize_email($d['contact']['email']);
$enquiryEmail = sanitize_email($d['contact']['enquiry_email']);
get_header();
?>


<?php
get_template_part('site-navigation');
$book_id = vm_page_id('book');
$book_url = $book_id ? get_permalink($book_id) : '#books';
?>

<!-- HERO -->
<section id="hero">
  <div class="hero-inner">
    <p class="hero-eyebrow">Gospel Artist &bull; Author</p>
    <h1 class="hero-title">Virginia<br><em>Muiruri</em></h1>
    <p class="hero-sub"><?php echo esc_html($d['bio']['tagline']); ?></p>
    <p class="hero-verse">"They that wait upon the LORD shall renew their strength; they shall mount up with wings as eagles."<br>— Isaiah 40:31</p>
    <div class="hero-buttons">
      <a href="#music" class="btn-primary">Watch on YouTube</a>
    <a href="<?php echo esc_url($book_url); ?>" class="btn-secondary">Read My Book</a>
    </div>
  </div>
  <div class="scroll-hint">&#x2193; Scroll</div>
</section>

<!-- BIO -->
<section id="bio">
  <div class="bio-grid">
    <div class="bio-image-wrap" style="text-align:center;">
      <img src="<?php echo esc_url(get_theme_file_uri('assets/virginia-muiruri.jpg')); ?>" alt="Virginia Muiruri portrait" loading="lazy">
    </div>
    <div>
      <p class="section-label">About Virginia</p>
      <h2 class="section-title">A Remarkable<br><em>Journey of Faith</em></h2>
      <div class="divider"></div>
      <blockquote class="bio-quote">"<?php echo esc_html($d['bio']['quote']); ?>"</blockquote>
      <p class="bio-text"><?php echo esc_html($d['bio']['para1']); ?></p>
      <p class="bio-text"><?php echo esc_html($d['bio']['para2']); ?></p>
      <p class="bio-text"><?php echo esc_html($d['bio']['para3']); ?></p>
    </div>
  </div>
</section>

<!-- BOOKS -->
<section id="books">
  <div class="books-inner">
    <p class="section-label">Published Works</p>
    <h2 class="section-title">The <em>Book</em></h2>
    <div class="divider"></div>
    <div class="book-card">
      <div>
        <img class="book-cover-img" src="<?php echo esc_url(get_theme_file_uri('assets/book-cover.jpg')); ?>" alt="Soaring Above The Clouds book cover" loading="lazy">
      </div>
      <div>
        <h3 class="book-title"><?php echo esc_html($d['book']['title']); ?></h3>
        <p class="book-subtitle"><?php echo esc_html($d['book']['subtitle']); ?></p>
        <?php if (!empty($d['book']['description'])): ?>
        <p class="book-desc"><?php echo nl2br(esc_html($d['book']['description'])); ?></p>
        <?php else: ?>
        <p class="book-desc">Born and raised in Kenya's Central region during the period of the British Colonial rule, Virginia Muiruri had to go through a difficult period in her childhood. Her parents were among the freedom fighters incarcerated in colonial jails after a state of emergency was declared in 1952 at the height of the Mau Mau war. She has shared the suffering she had to undergo, jointly with her two sisters in the absence of their parents. How they survived the entire emergency period is what makes the book interesting.</p>
        <p class="book-desc">After pulling through the numerous hardships, Virginia still managed to enroll in school. Though circumstances did not allow her to go far with her education, she still went against odds to seek for greener pastures outside the country. She has lived and worked in both the United Kingdom and the United States of America, where she is now a proud US citizen.</p>
        <p class="book-desc">A seasoned gospel artist, Virginia is a Certified Nursing Assistant (CNA) and a Home Health Aide (HHA). Her dedication to caring for others is evident not only in her music but also in her hands-on approach to healthcare. With a commitment to making a positive impact on individuals' lives, she has brought comfort and care to countless patients during her time in the healthcare industry.</p>
        <?php endif; ?>
        <div class="book-card-actions">
          <a class="buy-btn outline" href="<?php echo esc_url($book_url); ?>">Explore the Book</a>
          <a href="<?php echo esc_url($d['book']['link_amazon'], ['https', 'http']); ?>" target="_blank" rel="noopener" class="buy-btn primary">Buy on Amazon</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MUSIC -->
<section id="music">
  <div class="music-header">
    <p class="section-label">Original Gospel Music</p>
    <h2 class="section-title">Listen &amp; <em>Be Uplifted</em></h2>
    <div class="divider"></div>
  </div>
  <div class="music-grid" id="musicGrid">
  </div>
</section>

<!-- VIDEO MODAL -->
<div class="modal-overlay" id="videoModal">
  <div class="modal-inner">
    <button class="modal-close" id="modalClose">&times;</button>
    <div class="modal-video">
      <iframe id="modalIframe" title="YouTube video" allow="autoplay; encrypted-media" allowfullscreen></iframe>
    </div>
  </div>
</div>

<!-- MINISTRY -->
<section id="ministry">
  <div class="ministry-inner">
    <p class="section-label">The Message</p>
    <h2 class="section-title">A Ministry of <em>Hope</em></h2>
    <div class="divider divider-center"></div>
    <p class="ministry-text"><?php echo esc_html($d['ministry']['message']); ?></p>
    <p class="bible-verse">"<?php echo esc_html($d['ministry']['verse']); ?>"</p>
    <p class="verse-ref">— <?php echo esc_html($d['ministry']['verse_ref']); ?></p>
    <div style="margin-top:2.5rem;">
      <a href="<?php echo esc_url($d['social']['youtube']); ?>" target="_blank" class="btn-primary">Subscribe on YouTube</a>
    </div>
  </div>
</section>

<!-- SOCIAL -->
<section id="social">
  <p class="section-label" style="text-align:center;">Connect With Virginia</p>
  <h2 class="section-title" style="text-align:center; max-width:500px; margin:0 auto 0.5rem;">Follow the <em>Journey</em></h2>
  <div class="divider divider-center"></div>
  <div class="social-icons">

    <a href="<?php echo esc_url($d['social']['youtube']); ?>" target="_blank" class="social-link">
      <div class="social-icon-circle">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M21.8 8s-.2-1.4-.8-2c-.8-.8-1.6-.8-2-.9C16.8 5 12 5 12 5s-4.8 0-7 .1c-.4.1-1.2.1-2 .9-.6.6-.8 2-.8 2S2 9.6 2 11.2v1.5c0 1.6.2 3.2.2 3.2s.2 1.4.8 2c.8.8 1.8.8 2.3.9C6.8 19 12 19 12 19s4.8 0 7-.1c.4-.1 1.2-.1 2-.9.6-.6.8-2 .8-2s.2-1.6.2-3.2v-1.5C22 9.6 21.8 8 21.8 8zM9.7 14.5V9l5.4 2.8-5.4 2.7z"/></svg>
      </div>
      <span class="social-label">YouTube</span>
    </a>

    <a href="<?php echo esc_url($d['social']['facebook']); ?>" target="_blank" class="social-link">
      <div class="social-icon-circle">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
      </div>
      <span class="social-label">Facebook</span>
    </a>

    <a href="<?php echo esc_url($d['social']['tiktok']); ?>" target="_blank" class="social-link">
      <div class="social-icon-circle">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.77 1.52V6.76a4.85 4.85 0 0 1-1-.07z"/></svg>
      </div>
      <span class="social-label">TikTok</span>
    </a>

    <a href="mailto:<?php echo esc_html($publicEmail); ?>" class="social-link">
      <div class="social-icon-circle">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,4 12,13 2,4"/></svg>
      </div>
      <span class="social-label">Email</span>
    </a>

  </div>
</section>

<!-- CONTACT -->
<section id="contact" tabindex="-1" aria-labelledby="contact-heading">
  <div class="contact-grid">
    <div class="contact-info">
      <p class="section-label">Get In Touch</p>
      <h2 class="section-title" id="contact-heading">Send a <em>Message</em></h2>
      <div class="divider"></div>
      <p>To enquire about her book, or simply share how her music has touched your life — Virginia would love to hear from you.</p>
      <div class="contact-detail"><strong>Phone:</strong>&nbsp; <?php echo esc_html($d['contact']['phone']); ?></div>
      <div class="contact-detail"><strong>Email:</strong>&nbsp; <a href="mailto:<?php echo esc_html($publicEmail); ?>"><?php echo esc_html($publicEmail); ?></a></div>
      <?php if ($publicEmail !== $enquiryEmail): ?>
      <div class="contact-detail"><strong>Enquiries:</strong>&nbsp; <a href="mailto:<?php echo esc_html($enquiryEmail); ?>"><?php echo esc_html($enquiryEmail); ?></a></div>
      <?php endif; ?>
      <div class="contact-detail"><strong>Location:</strong>&nbsp; <?php echo esc_html($d['contact']['location']); ?></div>
    </div>
    <form class="contact-form" id="contactForm" novalidate>
      <div hidden><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="form-group">
        <input type="text" id="fname" aria-label="Your name" name="name" placeholder="Your Name" required maxlength="100">
      </div>
      <div class="form-group">
        <input type="email" id="femail" aria-label="Your email" name="email" placeholder="Your Email" required maxlength="200">
      </div>
      <div class="form-group">
        <textarea id="fmessage" aria-label="Your message" name="message" placeholder="Your Message" required maxlength="2000"></textarea>
      </div>
      <button type="submit" class="btn-primary" style="align-self:flex-start;">Send Message</button>
      <p class="form-msg" id="formMsg" role="status"></p>
    </form>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <p>&copy; <span id="yr"></span> Virginia Muiruri. All rights reserved. &nbsp;|&nbsp; <a href="mailto:<?php echo esc_html($publicEmail); ?>"><?php echo esc_html($publicEmail); ?></a></p>
</footer>

<?php get_footer(); ?>
