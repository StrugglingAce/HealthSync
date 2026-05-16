// ============================================================
// Health Sync — App JS
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

  // ── Sidebar toggle on mobile (tap logo area) ──────────────
  const sidebar = document.getElementById('hsSidebar');

  // ── Animate progress rings on load ───────────────────────
  document.querySelectorAll('[data-ring]').forEach(ring => {
    const pct   = parseFloat(ring.dataset.ring) || 0;
    const r     = parseFloat(ring.dataset.r) || 35;
    const circ  = 2 * Math.PI * r;
    const fill  = ring.querySelector('.ring-fill');
    if (fill) {
      fill.style.strokeDasharray  = circ;
      fill.style.strokeDashoffset = circ;
      requestAnimationFrame(() => {
        fill.style.transition = 'stroke-dashoffset 1.2s cubic-bezier(0.34, 1.56, 0.64, 1)';
        fill.style.strokeDashoffset = circ - (pct / 100) * circ;
      });
    }
  });

  // ── Animate progress bars ─────────────────────────────────
  document.querySelectorAll('.hs-prog-fill[data-pct]').forEach(bar => {
    const pct = parseFloat(bar.dataset.pct) || 0;
    bar.style.width = '0%';
    requestAnimationFrame(() => {
      bar.style.width = pct + '%';
    });
  });

  // ── Habit dot toggles ─────────────────────────────────────
  document.querySelectorAll('.hs-habit-dot[data-habit-day]').forEach(dot => {
    dot.addEventListener('click', () => {
      dot.classList.toggle('done');
      dot.textContent = dot.classList.contains('done') ? '✓' : '';
      // TODO: AJAX call to save habit completion
      // fetch('/api/habits.php', { method: 'POST', body: JSON.stringify({ ... }) })
    });
  });

  // ── Modal helpers ─────────────────────────────────────────
  window.openModal = function(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('show');
  };

  window.closeModal = function(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('show');
  };

  // Close on backdrop click
  document.querySelectorAll('.hs-modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', e => {
      if (e.target === backdrop) backdrop.classList.remove('show');
    });
  });

  // ── Fasting timer ─────────────────────────────────────────
  const timerDisplay = document.getElementById('fastTimerDisplay');
  const fastRingFill = document.getElementById('fastRingFill');
  let   fastInterval = null;

  window.startFastTimer = function(startTimestamp, durationHours) {
    if (fastInterval) clearInterval(fastInterval);

    const totalMs = durationHours * 3600 * 1000;
    const R = 68, CIRC = 2 * Math.PI * R;
    if (fastRingFill) {
      fastRingFill.style.strokeDasharray  = CIRC;
    }

    function tick() {
      const elapsed = Date.now() - startTimestamp;
      const remain  = Math.max(0, totalMs - elapsed);
      const pct     = Math.min(100, (elapsed / totalMs) * 100);

      const h = Math.floor(remain / 3600000);
      const m = Math.floor((remain % 3600000) / 60000);
      const s = Math.floor((remain % 60000) / 1000);

      if (timerDisplay) {
        timerDisplay.textContent =
          String(h).padStart(2,'0') + ':' +
          String(m).padStart(2,'0') + ':' +
          String(s).padStart(2,'0');
      }

      if (fastRingFill) {
        fastRingFill.style.strokeDashoffset = CIRC - (pct / 100) * CIRC;
      }

      if (remain <= 0) {
        clearInterval(fastInterval);
        timerDisplay && (timerDisplay.textContent = 'Complete! 🎉');
      }
    }

    tick();
    fastInterval = setInterval(tick, 1000);
  };

  // ── Training — add exercise row ───────────────────────────
  window.addExerciseRow = function() {
    const container = document.getElementById('exerciseList');
    if (!container) return;
    const row = document.createElement('div');
    row.className = 'hs-exercise-row';
    row.innerHTML = `
      <div class="hs-exercise-icon" style="background:var(--blue-dim)">🏋️</div>
      <div class="hs-exercise-info">
        <input class="hs-input" placeholder="Exercise name" style="margin-bottom:4px">
        <div class="hs-set-inputs">
          <input class="hs-set-input" type="number" placeholder="Sets" min="1">
          <input class="hs-set-input" type="number" placeholder="Reps" min="1">
          <input class="hs-set-input" type="number" placeholder="kg" min="0" step="0.5">
        </div>
      </div>
      <button class="hs-btn hs-btn-ghost hs-btn-icon hs-btn-sm" onclick="this.closest('.hs-exercise-row').remove()">✕</button>
    `;
    container.appendChild(row);
  };

  // ── Log form — water quick-add ────────────────────────────
  window.addWater = function(ml) {
    const input = document.getElementById('waterInput');
    if (input) {
      input.value = (parseFloat(input.value) || 0) + ml;
    }
  };

  // ── Tooltips (Bootstrap) ──────────────────────────────────
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el);
  });

});