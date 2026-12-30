// ========================================
//   HomeNeedsPro – Main JavaScript
// ========================================

// ---------- NAVBAR SCROLL EFFECT ----------
const header = document.getElementById('header');
window.addEventListener('scroll', () => {
  if (window.scrollY > 50) {
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
  toggleBackToTop();
});

// ---------- HAMBURGER MENU ----------
const hamburger = document.getElementById('hamburger');
const navLinks  = document.getElementById('navLinks');

hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('open');
  navLinks.classList.toggle('open');

  // Also toggle nav actions
  const navActions = document.querySelector('.nav-actions');
  if (navActions) navActions.classList.toggle('open');
});

// Close menu when a link is clicked
document.querySelectorAll('.nav-links a').forEach(link => {
  link.addEventListener('click', () => {
    hamburger.classList.remove('open');
    navLinks.classList.remove('open');
    const navActions = document.querySelector('.nav-actions');
    if (navActions) navActions.classList.remove('open');
  });
});

// ---------- BACK TO TOP ----------
const backToTop = document.getElementById('backToTop');

function toggleBackToTop() {
  if (window.scrollY > 400) {
    backToTop.classList.add('visible');
  } else {
    backToTop.classList.remove('visible');
  }
}

// ---------- SEARCH HANDLER ----------
function handleSearch() {
  const city    = document.getElementById('cityInput')?.value.trim();
  const service = document.getElementById('serviceInput')?.value.trim();

  if (!city && !service) {
    alert('Please enter your city or the service you need.');
    return;
  }

  // Build query params and redirect to services page
  const params = new URLSearchParams();
  if (city)    params.set('city', city);
  if (service) params.set('service', service);

  window.location.href = `pages/services.html?${params.toString()}`;
}

// Allow pressing Enter in search inputs to trigger search
document.querySelectorAll('.search-bar input').forEach(input => {
  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') handleSearch();
  });
});

// ---------- SCROLL REVEAL ANIMATION ----------
const revealElements = document.querySelectorAll(
  '.service-card, .step-card, .testimonial-card, .partner-stat-card'
);

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => {
        entry.target.style.opacity  = '1';
        entry.target.style.transform = 'translateY(0)';
      }, i * 80);
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });

revealElements.forEach(el => {
  el.style.opacity   = '0';
  el.style.transform = 'translateY(24px)';
  el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
  revealObserver.observe(el);
});

// ---------- ACTIVE NAV LINK ----------
const currentPage = window.location.pathname.split('/').pop() || 'index.html';
document.querySelectorAll('.nav-links a').forEach(link => {
  const linkPage = link.getAttribute('href').split('/').pop();
  if (linkPage === currentPage) {
    link.classList.add('active');
  } else {
    link.classList.remove('active');
  }
});