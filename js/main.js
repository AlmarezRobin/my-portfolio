document.getElementById('year').textContent = new Date().getFullYear();

// Nav background on scroll
const nav = document.getElementById('top-nav');
const onScroll = () => {
  const scrolled = window.scrollY > 20;
  nav.classList.toggle('bg-white/90', scrolled);
  nav.classList.toggle('backdrop-blur', scrolled);
  nav.classList.toggle('shadow-sm', scrolled);
};
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

// Mobile menu
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
menuBtn.addEventListener('click', () => {
  const open = mobileMenu.classList.toggle('hidden') === false;
  menuBtn.setAttribute('aria-expanded', String(open));
});
mobileMenu.querySelectorAll('a').forEach(a =>
  a.addEventListener('click', () => {
    mobileMenu.classList.add('hidden');
    menuBtn.setAttribute('aria-expanded', 'false');
  })
);

// Reveal on scroll
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('in');
      revealObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// Active nav link
const links = document.querySelectorAll('header .nav-link');
const sectionObserver = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (!e.isIntersecting) return;
    links.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + e.target.id));
  });
}, { rootMargin: '-45% 0px -50% 0px' });
document.querySelectorAll('main section[id]').forEach(s => sectionObserver.observe(s));

// Project filters
const filterBtns = document.querySelectorAll('.filter-btn');
const projects = document.querySelectorAll('.project');
filterBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    const f = btn.dataset.filter;
    filterBtns.forEach(b => {
      const on = b === btn;
      b.classList.toggle('bg-navy-900', on);
      b.classList.toggle('text-white', on);
      b.classList.toggle('bg-white', !on);
      b.classList.toggle('text-navy-900', !on);
      b.classList.toggle('border', !on);
    });
    projects.forEach(p => {
      p.classList.toggle('hidden', f !== 'all' && p.dataset.cat !== f);
    });
  });
});

// Certificate viewer
const certDialog = document.getElementById('cert-dialog');
const certImg = document.getElementById('cert-dialog-img');
const certTitle = document.getElementById('cert-dialog-title');
document.querySelectorAll('.cert-open').forEach(btn => {
  btn.addEventListener('click', () => {
    certImg.src = btn.dataset.src;
    certImg.alt = btn.querySelector('img').alt;
    certTitle.textContent = btn.dataset.title;
    certDialog.showModal();
  });
});
document.getElementById('cert-dialog-close').addEventListener('click', () => certDialog.close());
// Click on the dark backdrop closes it too
certDialog.addEventListener('click', e => {
  if (e.target === certDialog) certDialog.close();
});

// Contact form -> contact.php (PHPMailer over SMTP)
const form = document.getElementById('contact-form');
const submitBtn = document.getElementById('contact-submit');
const submitLabel = document.getElementById('contact-submit-label');
const spinner = document.getElementById('contact-spinner');
const statusEl = document.getElementById('contact-status');
document.getElementById('started_at').value = Date.now();

const STATUS_STYLES = {
  success: ['bg-emerald-50', 'text-emerald-800'],
  error: ['bg-red-50', 'text-red-800']
};
const showStatus = (type, text) => {
  statusEl.classList.remove('hidden', ...STATUS_STYLES.success, ...STATUS_STYLES.error);
  statusEl.classList.add(...STATUS_STYLES[type]);
  statusEl.textContent = text;
};
const setSending = sending => {
  submitBtn.disabled = sending;
  spinner.classList.toggle('hidden', !sending);
  submitLabel.textContent = sending ? 'Sending…' : 'Send Message';
};

form.addEventListener('submit', async e => {
  e.preventDefault();
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  setSending(true);
  statusEl.classList.add('hidden');
  try {
    const res = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { Accept: 'application/json' }
    });
    let data;
    try {
      data = await res.json();
    } catch {
      // Not JSON: usually the page was opened as a file or PHP isn't running.
      throw new Error('no-php');
    }
    showStatus(data.ok ? 'success' : 'error', data.message);
    if (data.ok) {
      form.reset();
      document.getElementById('started_at').value = Date.now();
    }
  } catch (err) {
    showStatus('error', err.message === 'no-php'
      ? 'The contact form needs a PHP server. Please email me directly.'
      : 'Could not reach the server. Please check your connection and try again, or email me directly.');
  } finally {
    setSending(false);
  }
});
