// Year
document.getElementById('yr').textContent = new Date().getFullYear();

// Hamburger
const ham = document.getElementById('hamburger');
const nav = document.getElementById('navLinks');
ham.addEventListener('click', () => {
  ham.setAttribute('aria-expanded', String(nav.classList.toggle('open')));
});
const contactSection = document.getElementById('contact');
document.querySelectorAll('.nav-links a').forEach(a => a.addEventListener('click', event => {
  nav.classList.remove('open');
  ham.setAttribute('aria-expanded', 'false');
  if (a.getAttribute('href') !== '#contact' || !contactSection ||
      event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
  event.preventDefault();
  if (location.hash !== '#contact') history.pushState(null, '', '#contact');
  contactSection.focus({preventScroll: true});
  contactSection.scrollIntoView({
    block: 'start',
    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
  });
}));

// Songs data
const songs = vmHome.songs;

const grid = document.getElementById('musicGrid');
songs.forEach(s => {
  if (!/^[A-Za-z0-9_-]{11}$/.test(s.id)) return;
  const card = document.createElement('div');
  card.className = 'song-card';
  card.innerHTML = `
    <div class="song-thumb">
      <img src="https://img.youtube.com/vi/${s.id}/mqdefault.jpg" alt="" loading="lazy">
      <div class="play-overlay">
        <div class="play-circle">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><polygon points="5,3 19,12 5,21"/></svg>
        </div>
      </div>
    </div>
    <div class="song-info">
      <p class="song-num">Track <span></span></p>
      <p class="song-name"></p>
    </div>`;
  card.querySelector('.song-name').textContent = s.title;
  card.querySelector('.song-num span').textContent = s.num;
  card.querySelector('img').alt = s.title;
  card.addEventListener('click', () => openModal(s.id));
  grid.appendChild(card);
});

// Modal
const modal = document.getElementById('videoModal');
const iframe = document.getElementById('modalIframe');
function openModal(id) {
  iframe.src = `https://www.youtube.com/embed/${id}?autoplay=1`;
  modal.classList.add('open');
  document.body.style.overflow = 'hidden';
}
document.getElementById('modalClose').addEventListener('click', closeModal);
modal.addEventListener('click', e => { if(e.target === modal) closeModal(); });
document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });
function closeModal() {
  modal.classList.remove('open');
  iframe.src = '';
  document.body.style.overflow = '';
}

// Submit enquiries to the site's PHP handler.
document.getElementById('contactForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const name = document.getElementById('fname').value.trim();
  const email = document.getElementById('femail').value.trim();
  const message = document.getElementById('fmessage').value.trim();
  const msg = document.getElementById('formMsg');
  const btn = this.querySelector('button[type="submit"]');
  const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if(!name || !email || !message) { msg.className='form-msg error'; msg.textContent='Please fill in all fields.'; return; }
  if(!emailRe.test(email)) { msg.className='form-msg error'; msg.textContent='Please enter a valid email address.'; return; }
  btn.textContent='Sending...'; btn.disabled=true;
  try {
    const res = await fetch(vmHome.contactUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-VM-Nonce': vmHome.nonce },
      body: JSON.stringify({ name: name, email: email, message: message, website: this.elements.website.value })
    });
    const result = await res.json();
    if (res.ok && result.success === true) {
      msg.className='form-msg success';
      msg.textContent=result.message;
      this.reset();
    } else {
      msg.className='form-msg error';
      msg.textContent=result.message || 'Something went wrong. Please use the email link on this page.';
    }
  } catch(err) {
    msg.className='form-msg error';
    msg.textContent='Connection error. Please try again or use the email link on this page.';
  }
  btn.textContent='Send Message'; btn.disabled=false;
});
