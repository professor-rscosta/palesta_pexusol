/* ══════════════════════════════════════════════════════════════════
   LETRAMENTO DIGITAL & IA NA PRÁTICA — USINA DO SOL · UNEB
   app.js · Prof. Me. Ramon Santos Costa · 2026
══════════════════════════════════════════════════════════════════ */

const slides = document.querySelectorAll('.slide');
const total  = slides.length;
let cur = 0;

/* ── Bloco labels for the nav pill ── */
const mods = [
  { from: 0,  to: 0,  label: 'Capa'           },
  { from: 1,  to: 3,  label: 'Identidade'      },
  { from: 4,  to: 7,  label: '🎬 Abertura'     },
  { from: 8,  to: 12, label: '🌍 Realidade'    },
  { from: 13, to: 17, label: '🤖 IA'           },
  { from: 18, to: 22, label: '🚀 O Curso'      },
  { from: 23, to: 24, label: '💡 Engajamento'  },
];

function getLabel(i) {
  for (const m of mods) if (i >= m.from && i <= m.to) return m.label;
  return '';
}

/* ── Core navigation function ── */
function go(d) {
  slides[cur].classList.remove('active');
  cur = (cur + d + total) % total;
  slides[cur].classList.add('active');
  document.getElementById('ctr').textContent  = (cur + 1) + ' / ' + total;
  document.getElementById('pbar').style.width = ((cur + 1) / total * 100) + '%';
  document.getElementById('nmod').textContent  = getLabel(cur);
}

/* ── Init progress bar ── */
document.getElementById('pbar').style.width = (1 / total * 100) + '%';

/* ── Keyboard navigation ── */
document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight' || e.key === ' ')     { e.preventDefault(); go(1);  }
  if (e.key === 'ArrowLeft'  || e.key === 'ArrowUp') { e.preventDefault(); go(-1); }
});

/* ── Touch / swipe navigation ── */
let touchStartX = 0;
document.addEventListener('touchstart', e => {
  touchStartX = e.touches[0].clientX;
});
document.addEventListener('touchend', e => {
  const dx = e.changedTouches[0].clientX - touchStartX;
  if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
});
