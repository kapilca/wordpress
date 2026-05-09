/**
 * TechCo - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
  const header = document.querySelector('.site-header');
  
  if (header) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });
  }
  
  // Reveal animations on scroll
  const revealElements = document.querySelectorAll('.feature-card, .stat-item, .cta-section');
  
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('reveal');
        revealObserver.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1
  });
  
  revealElements.forEach(el => {
    revealObserver.observe(el);
  });
});
