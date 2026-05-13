/**
 * MicroXP - Main JavaScript
 * Vanilla JS only, no external framework
 */

'use strict';

// ── Utility: Toggle Password Visibility ──────────────────────
function togglePassword(fieldId) {
  const field = document.getElementById(fieldId);
  if (!field) return;
  field.type = field.type === 'password' ? 'text' : 'password';
}

// ── Utility: Update File Upload Label ────────────────────────
function updateFileLabel(input) {
  const label = document.getElementById('fileLabel');
  if (!label) return;
  if (input.files && input.files.length > 0) {
    const file = input.files[0];
    const sizeMB = (file.size / 1024 / 1024).toFixed(1);
    label.textContent = `${file.name} (${sizeMB} MB)`;
    label.closest('.file-upload-label').style.borderColor = 'var(--primary)';
    label.closest('.file-upload-label').style.background  = 'var(--primary-light)';
  } else {
    label.textContent = 'Klik atau drag file ke sini';
  }
}

// ── Auto-dismiss Alerts ───────────────────────────────────────
(function autoDismissAlerts() {
  const alerts = document.querySelectorAll('.alert-success, .alert-info');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });
})();

// ── Confirm on Dangerous Actions ─────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm)) {
      e.preventDefault();
    }
  });
});

// ── Character Counter for Textareas ──────────────────────────
document.querySelectorAll('textarea[maxlength], textarea[minlength]').forEach(textarea => {
  const min = parseInt(textarea.getAttribute('minlength') || 0);
  const hint = textarea.closest('.form-group')?.querySelector('.form-hint');
  if (!hint || !min) return;

  const updateCount = () => {
    const len = textarea.value.length;
    const remaining = min - len;
    if (remaining > 0) {
      hint.textContent = `Minimal ${min} karakter (kurang ${remaining} karakter lagi)`;
      hint.style.color = 'var(--warning)';
    } else {
      hint.style.color = 'var(--success)';
    }
  };

  textarea.addEventListener('input', updateCount);
});

// ── Compensation Formatter ────────────────────────────────────
(function formatCompensationInput() {
  const compInput = document.getElementById('compensation');
  if (!compInput) return;

  const preview = document.createElement('div');
  preview.className = 'form-hint';
  preview.style.fontWeight = '600';
  preview.style.color = 'var(--primary)';
  compInput.closest('.form-group')?.appendChild(preview);

  const updatePreview = () => {
    const val = parseFloat(compInput.value) || 0;
    if (val > 0) {
      const fee = val * 0.1;
      const net = val - fee;
      preview.textContent = `Kandidat menerima: Rp ${net.toLocaleString('id-ID')} (setelah platform fee 10%)`;
    } else {
      preview.textContent = '';
    }
  };

  compInput.addEventListener('input', updatePreview);
  updatePreview();
})();

// ── Star Rating Interactivity ─────────────────────────────────
(function initStarRatings() {
  document.querySelectorAll('.star-picker').forEach(picker => {
    const labels = picker.querySelectorAll('label');
    labels.forEach(label => {
      label.addEventListener('click', () => {
        const score = label.getAttribute('for').replace(/\D/g, '');
        picker.closest('.form-group')?.querySelector('.star-score-display')?.remove();
        const display = document.createElement('div');
        display.className = 'star-score-display';
        display.style.cssText = 'text-align:center;font-weight:700;color:var(--primary);font-size:.9rem;margin-top:.5rem;';
        display.textContent = `${score}/5 bintang`;
        picker.after(display);
      });
    });
  });
})();

// ── Skills Tag Input ──────────────────────────────────────────
(function initSkillsTagInput() {
  const skillsInput = document.getElementById('skills_required');
  if (!skillsInput) return;

  const container = skillsInput.closest('.form-group');
  if (!container) return;

  const preview = document.createElement('div');
  preview.style.cssText = 'display:flex;flex-wrap:wrap;gap:.3rem;margin-top:.5rem;';
  container.appendChild(preview);

  const updatePreview = () => {
    const skills = skillsInput.value
      .split(',')
      .map(s => s.trim())
      .filter(Boolean);
    preview.innerHTML = '';
    skills.forEach(skill => {
      const tag = document.createElement('span');
      tag.className = 'skill-tag';
      tag.textContent = skill;
      preview.appendChild(tag);
    });
  };

  skillsInput.addEventListener('input', updatePreview);
  updatePreview();
})();

// ── File Drag & Drop ──────────────────────────────────────────
(function initFileDragDrop() {
  const zone = document.getElementById('fileZone');
  if (!zone) return;

  ['dragenter', 'dragover'].forEach(evt => {
    zone.addEventListener(evt, e => {
      e.preventDefault();
      zone.querySelector('.file-upload-label').style.borderColor = 'var(--primary)';
    });
  });

  ['dragleave', 'drop'].forEach(evt => {
    zone.addEventListener(evt, e => {
      e.preventDefault();
      if (evt === 'drop') {
        const input = zone.querySelector('.file-input');
        if (input && e.dataTransfer.files.length) {
          input.files = e.dataTransfer.files;
          updateFileLabel(input);
        }
      }
    });
  });
})();

// ── Active nav link hilighter ─────────────────────────────────
(function highlightActiveNav() {
  const path = window.location.pathname;
  document.querySelectorAll('.nav-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && path.includes(href.split('/').pop())) {
      link.classList.add('active');
    }
  });
})();

// ── Smooth scroll to #apply ───────────────────────────────────
document.querySelectorAll('a[href="#apply"]').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    document.getElementById('apply')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
});
