<?php
$vm_home_url = home_url('/');
$vm_book_id = vm_page_id('book');
$vm_book_url = $vm_book_id ? get_permalink($vm_book_id) : $vm_home_url . '#books';
?>
<nav class="vm-navigation" aria-label="Main navigation">
  <a href="<?php echo esc_url($vm_home_url); ?>" class="nav-logo">Virginia Muiruri</a>
  <ul class="nav-links" id="navLinks">
    <li><a href="<?php echo esc_url($vm_home_url); ?>"<?php if (is_front_page()) echo ' aria-current="page"'; ?>>Home</a></li>
   <li><a href="<?php echo esc_url($vm_book_url); ?>"<?php if (is_page_template('book-template.php')) echo ' aria-current="page"'; ?>>Soaring Above the Clouds</a></li>
    <li><a href="<?php echo esc_url(is_front_page() ? '#contact' : $vm_home_url . '#contact'); ?>">Contact Us</a></li>
  </ul>
  <?php if (is_front_page()): ?>
  <button type="button" class="hamburger" id="hamburger" aria-label="Menu" aria-controls="navLinks" aria-expanded="false">
    <span></span><span></span><span></span>
  </button>
  <?php endif; ?>
</nav>
