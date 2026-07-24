const navToggle = document.getElementById('navToggle');
const menu = document.getElementById('mobileMenu');
const closeBtn = document.getElementById('navClose');

let lastFocusedBeforeOpen = null;

function openMenu(){
  lastFocusedBeforeOpen = document.activeElement;
  menu.hidden = false;                             // render it
  menu.setAttribute('aria-hidden', 'false');
  navToggle.setAttribute('aria-expanded', 'true');
  requestAnimationFrame(() => {                    // next frame → animate in
    menu.classList.add('open');
  });
  document.body.style.overflow = 'hidden';         // lock scroll
}

function closeMenu(){
  menu.classList.remove('open');                   // animate out
  menu.setAttribute('aria-hidden', 'true');
  navToggle.setAttribute('aria-expanded', 'false');
  const onEnd = () => {                            // hide after transition ends
    menu.hidden = true;
    menu.removeEventListener('transitionend', onEnd);
  };
  menu.addEventListener('transitionend', onEnd);
  document.body.style.overflow = '';
  if (lastFocusedBeforeOpen) lastFocusedBeforeOpen.focus();
}

// Ensure closed state on initial load / refresh
document.addEventListener('DOMContentLoaded', () => {
  menu.classList.remove('open');
  menu.setAttribute('aria-hidden', 'true');
  menu.hidden = true;
  navToggle.setAttribute('aria-expanded', 'false');
});

navToggle.addEventListener('click', openMenu);
closeBtn.addEventListener('click', closeMenu);

// Close on link click or backdrop click (unchanged)
menu.addEventListener('click', (e) => {
  if (e.target.closest('.mobile-link')) return closeMenu();
  const inner = menu.querySelector('.mobile-menu-inner');
  if (inner && !inner.contains(e.target)) closeMenu();
});

// ESC to close (unchanged)
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && menu.classList.contains('open')) closeMenu();
});
