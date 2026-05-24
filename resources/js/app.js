//
/* ═══════════════════════════════════════════════════════════
   TaskFlow — app.js
   Handles: sidebar, dropdowns, modals, flash messages,
            progress sliders, confirm dialogs, tabs
═══════════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {

  // ─── Sidebar toggle (mobile) ────────────────────────────
  const sidebar     = document.getElementById('sidebar');
  const menuToggle  = document.getElementById('menuToggle');
  const sideOverlay = document.getElementById('sideOverlay');

  menuToggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
    sideOverlay?.classList.toggle('open');
  });
  sideOverlay?.addEventListener('click', () => {
    sidebar?.classList.remove('open');
    sideOverlay?.classList.remove('open');
  });

  // ─── Dropdowns ──────────────────────────────────────────
  document.querySelectorAll('[data-dropdown]').forEach(trigger => {
    trigger.addEventListener('click', e => {
      e.stopPropagation();
      const target = document.getElementById(trigger.dataset.dropdown);
      // Close all others
      document.querySelectorAll('.dropdown-menu.open').forEach(m => {
        if (m !== target) m.classList.remove('open');
      });
      target?.classList.toggle('open');
    });
  });
  document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'));
  });

  // ─── Modals ──────────────────────────────────────────────
  document.querySelectorAll('[data-modal-open]').forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = document.getElementById(btn.dataset.modalOpen);
      modal?.classList.add('open');
    });
  });
  document.querySelectorAll('[data-modal-close], .modal-overlay').forEach(el => {
    el.addEventListener('click', e => {
      if (e.target === el) {
        el.closest?.('.modal-overlay')?.classList.remove('open');
        document.getElementById(el.dataset?.modalClose)?.classList.remove('open');
      }
    });
  });

  // ─── Tabs ────────────────────────────────────────────────
  document.querySelectorAll('.tab[data-tab]').forEach(tab => {
    tab.addEventListener('click', () => {
      const parent = tab.closest('[data-tabs]') || document;
      const group  = tab.dataset.tabGroup || 'default';
      parent.querySelectorAll(`.tab[data-tab-group="${group}"], .tab[data-tab]`).forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      parent.querySelectorAll('[data-tab-pane]').forEach(p => {
        p.style.display = p.dataset.tabPane === tab.dataset.tab ? '' : 'none';
      });
    });
  });

  // ─── Auto-dismiss flash messages ────────────────────────
  document.querySelectorAll('.flash-message').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity 0.4s, transform 0.4s';
      el.style.opacity = '0';
      el.style.transform = 'translateX(20px)';
      setTimeout(() => el.remove(), 400);
    }, 4000);
  });

  // ─── Confirm delete ──────────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      const msg = el.dataset.confirm || 'Are you sure?';
      if (!confirm(msg)) e.preventDefault();
    });
  });

  // ─── Progress range input ────────────────────────────────
  document.querySelectorAll('.progress-range').forEach(input => {
    const display = document.getElementById(input.dataset.display);
    const bar     = document.getElementById(input.dataset.bar);
    const update  = () => {
      const val = input.value;
      if (display) display.textContent = val + '%';
      if (bar) {
        bar.style.width = val + '%';
        bar.className = 'progress-bar-fill ' + (val >= 100 ? 'green' : val >= 60 ? '' : val >= 30 ? 'amber' : 'red');
      }
    };
    input.addEventListener('input', update);
    update();
  });

  // ─── Ajax progress update ────────────────────────────────
  document.querySelectorAll('[data-progress-form]').forEach(form => {
    form.addEventListener('change', async () => {
      const fd = new FormData(form);
      await fetch(form.action, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    });
  });

  // ─── Select-all checkboxes ───────────────────────────────
  document.querySelectorAll('[data-select-all]').forEach(cb => {
    cb.addEventListener('change', () => {
      const group = cb.dataset.selectAll;
      document.querySelectorAll(`[data-select-group="${group}"]`).forEach(c => { c.checked = cb.checked; });
    });
  });

  // ─── File input label update ─────────────────────────────
  document.querySelectorAll('.file-input-wrap input[type="file"]').forEach(input => {
    input.addEventListener('change', () => {
      const label = input.closest('.file-input-wrap')?.querySelector('.file-label');
      if (label) {
        label.textContent = input.files.length > 1
          ? `${input.files.length} files selected`
          : input.files[0]?.name || 'Choose file';
      }
    });
  });

  // ─── Char counter for textareas ──────────────────────────
  document.querySelectorAll('textarea[data-max]').forEach(ta => {
    const max     = parseInt(ta.dataset.max);
    const counter = document.createElement('span');
    counter.className = 'text-xs text-muted';
    counter.style.marginTop = '4px';
    counter.style.display = 'block';
    ta.parentNode.appendChild(counter);
    const update = () => {
      counter.textContent = `${ta.value.length} / ${max}`;
      counter.style.color = ta.value.length > max * 0.9 ? 'var(--amber)' : '';
    };
    ta.addEventListener('input', update);
    update();
  });

  // ─── Active nav highlight ────────────────────────────────
  const current = window.location.pathname;
  document.querySelectorAll('.nav-item[href]').forEach(link => {
    if (link.getAttribute('href') === current || current.startsWith(link.getAttribute('href') + '/')) {
      link.classList.add('active');
    }
  });

  // ─── Smooth scroll messages to bottom ───────────────────
  const msgContainer = document.getElementById('messagesContainer');
  if (msgContainer) {
    msgContainer.scrollTop = msgContainer.scrollHeight;
  }

  // ─── Mini donut chart (pure CSS/SVG, no lib) ─────────────
  document.querySelectorAll('[data-donut]').forEach(el => {
    const val  = parseInt(el.dataset.donut) || 0;
    const size = 40;
    const r    = 15;
    const circ = 2 * Math.PI * r;
    const dash = (val / 100) * circ;
    const color = val >= 100 ? '#10b981' : val >= 60 ? '#6366f1' : val >= 30 ? '#f59e0b' : '#ef4444';
    el.innerHTML = `
      <svg width="${size}" height="${size}" viewBox="0 0 ${size} ${size}">
        <circle cx="${size/2}" cy="${size/2}" r="${r}" fill="none" stroke="rgba(99,120,160,0.15)" stroke-width="4"/>
        <circle cx="${size/2}" cy="${size/2}" r="${r}" fill="none" stroke="${color}" stroke-width="4"
          stroke-dasharray="${dash} ${circ}" stroke-linecap="round"
          transform="rotate(-90 ${size/2} ${size/2})"/>
        <text x="${size/2}" y="${size/2+4}" text-anchor="middle" font-size="9" font-weight="700" fill="${color}" font-family="DM Sans">${val}%</text>
      </svg>`;
  });

});