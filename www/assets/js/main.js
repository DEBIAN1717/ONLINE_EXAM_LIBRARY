/* AATOL – Main JavaScript */
'use strict';

// ---- Sidebar toggle (mobile) --------------------------------
(function () {
  const menuBtn = document.querySelector('.topbar-menu-btn');
  const sidebar  = document.querySelector('.sidebar');
  const overlay  = document.querySelector('.sidebar-overlay');

  function openSidebar() {
    sidebar && sidebar.classList.add('open');
    overlay && overlay.classList.add('visible');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    sidebar && sidebar.classList.remove('open');
    overlay && overlay.classList.remove('visible');
    document.body.style.overflow = '';
  }

  menuBtn && menuBtn.addEventListener('click', openSidebar);
  overlay && overlay.addEventListener('click', closeSidebar);

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeSidebar();
  });
})();

// ---- Auto-dismiss flash messages ---------------------------
(function () {
  const flashMsgs = document.querySelectorAll('.flash-msg');
  flashMsgs.forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .5s ease';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 5000);
  });
})();

// ---- Password visibility toggle ----------------------------
document.querySelectorAll('.pw-toggle').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = btn.previousElementSibling;
    if (!input) return;
    const showing = input.type === 'text';
    input.type = showing ? 'password' : 'text';
    btn.innerHTML = showing
      ? '<i class="fas fa-eye"></i>'
      : '<i class="fas fa-eye-slash"></i>';
  });
});

// ---- File upload drag & drop --------------------------------
(function () {
  const zone = document.querySelector('.upload-zone');
  if (!zone) return;

  const input   = zone.querySelector('input[type="file"]');
  const preview = document.getElementById('file-preview');
  const nameEl  = document.getElementById('preview-name');
  const sizeEl  = document.getElementById('preview-size');

  zone.addEventListener('click', () => input && input.click());

  zone.addEventListener('dragover', e => {
    e.preventDefault();
    zone.classList.add('dragging');
  });
  zone.addEventListener('dragleave', () => zone.classList.remove('dragging'));
  zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('dragging');
    if (e.dataTransfer.files.length) {
      input.files = e.dataTransfer.files;
      showPreview(e.dataTransfer.files[0]);
    }
  });

  input && input.addEventListener('change', () => {
    if (input.files.length) showPreview(input.files[0]);
  });

  function showPreview(file) {
    if (!preview) return;
    if (nameEl) nameEl.textContent = file.name;
    if (sizeEl) sizeEl.textContent = formatBytes(file.size);
    preview.style.display = 'flex';
  }

  const removeBtn = document.getElementById('remove-file');
  removeBtn && removeBtn.addEventListener('click', () => {
    if (input) input.value = '';
    if (preview) preview.style.display = 'none';
  });
})();

// ---- Animate bar charts ------------------------------------
window.addEventListener('load', () => {
  document.querySelectorAll('.bar-chart-fill').forEach(el => {
    const target = el.dataset.width || '0';
    el.style.width = '0';
    setTimeout(() => { el.style.width = target + '%'; }, 200);
  });
});

// ---- Confirm delete ----------------------------------------
document.querySelectorAll('.delete-exam-btn').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm('Delete this examination? This action cannot be undone.')) {
      e.preventDefault();
    }
  });
});

// ---- Format bytes helper -----------------------------------
function formatBytes(bytes) {
  if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
  if (bytes >= 1048576)    return (bytes / 1048576).toFixed(2)    + ' MB';
  if (bytes >= 1024)       return (bytes / 1024).toFixed(2)       + ' KB';
  return bytes + ' B';
}
