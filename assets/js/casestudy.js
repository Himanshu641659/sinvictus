// ====== CONFIG ======
const JSON_URL = './cases.json'; // or './cases.php' if you prefer PHP
const VISIBLE = 3;               // how many cards shown on the right

// ====== STATE ======
let items = [];         // all cases
let start = 0;          // top index in the right list
let selectedId = null;  // currently selected case id

// ====== DOM ======
const railList = document.getElementById('railList');
const btnUp = document.getElementById('btnUp');
const btnDown = document.getElementById('btnDown');

// detail panel nodes
const detailImage = document.getElementById('detailImage');
const detailClient = document.getElementById('detailClient');
const detailChallenge = document.getElementById('detailChallenge');
const detailSolution = document.getElementById('detailSolution');
const detailImpact = document.getElementById('detailImpact');

// ====== INIT ======
init();
async function init() {
  try {

    if (window.caseStudies && Array.isArray(window.caseStudies) && window.caseStudies.length > 0) {
      items = window.caseStudies;
    } else {
      try {
        const res = await fetch(JSON_URL);
        if (res.ok) {
          items = await res.json();
        } else {
          items = [];
        }
      } catch (err) {
        console.warn('Could not fetch cases.json:', err);
        items = [];
      }
    }
    if (!Array.isArray(items)) throw new Error('JSON must be an array');

    // pick first as selected
    selectedId = items[0]?.id ?? null;

    renderRail();
    renderDetails(selectedId);

    btnUp.addEventListener('click', () => scrollRail(-1));
    btnDown.addEventListener('click', () => scrollRail(+1));

    // simple wheel scroll on rail
    document.querySelector('.rail-viewport').addEventListener('wheel', (e) => {
      if (Math.abs(e.deltaY) < 8) return;
      scrollRail(e.deltaY > 0 ? +1 : -1);
    }, { passive: true });

    // swipe (mobile)
    addSwipe(document.querySelector('.rail-viewport'));
  } catch (e) {
    railList.innerHTML = `<li style="color:#c00;background:#fee;padding:8px;border-radius:8px">${e.message}</li>`;
    console.error(e);
  }
}

// ====== RENDER RIGHT RAIL ======
function renderRail() {
  railList.innerHTML = '';
  if (items.length === 0) {
    railList.innerHTML = '<li style="padding:10px;color:#888">No case studies available.</li>';
    return;
  }
  const end = Math.min(start + VISIBLE, items.length);
  const slice = items.slice(start, end);

  slice.forEach((item) => {
    const li = document.createElement('li');
    li.className = 'rail-item' + (item.id === selectedId ? ' active' : '');
    li.dataset.id = item.id;

    const left = document.createElement('div');
    const title = document.createElement('div');
    title.className = 'rail-title';
    title.textContent = item.client;

    const meta = document.createElement('div');
    meta.className = 'rail-meta';
    meta.textContent = item.short_desc ?? item.short ?? (item.challenge ? item.challenge.slice(0, 60) + '…' : '');

    left.append(title, meta);
    li.append(left);

    // click to select
    li.addEventListener('click', () => {
      selectedId = item.id;
      renderDetails(item.id);
      // keep highlight
      renderRail();
    });

    railList.appendChild(li);

  });

  // enable/disable buttons based on bounds
  btnUp.disabled = (start <= 0);
  btnDown.disabled = (start + VISIBLE >= items.length);
}

// ====== RENDER LEFT DETAILS ======
function renderDetails(id) {
  const it = items.find(x => x.id === id);
  if (!it) return;

  detailImage.src = it.image;
  detailImage.alt = it.client + ' image';
  detailClient.textContent = it.client;
  detailChallenge.textContent = it.challenge;
  detailSolution.textContent = it.solution;
  detailImpact.textContent = it.impact;
}

// ====== SCROLL RIGHT LIST ======
function scrollRail(step) {
  const next = clamp(start + step, 0, Math.max(0, items.length - VISIBLE));
  if (next !== start) {
    start = next;
    renderRail();
    // if selected item scrolled out, keep selection on first visible
    const visibleIds = items.slice(start, start + VISIBLE).map(x => x.id);
    if (!visibleIds.includes(selectedId)) {
      selectedId = visibleIds[0];
      renderDetails(selectedId);
      renderRail();
    }
  }
}

function clamp(v, a, b) { return Math.min(Math.max(v, a), b); }

// ====== HELPERS ======
function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }

function addSwipe(el) {
  let startY = 0, active = false;
  el.addEventListener('touchstart', (e) => { active = true; startY = e.touches[0].clientY; }, { passive: true });
  el.addEventListener('touchmove', (e) => {
    if (!active) return;
    const dy = e.touches[0].clientY - startY;
    if (Math.abs(dy) > 40) {
      scrollRail(dy < 0 ? +1 : -1);
      active = false;
    }
  }, { passive: true });
  el.addEventListener('touchend', () => active = false);
}
