/* AATOL – Form Validation */
'use strict';

// ---- Password strength -----------------------------------------
function checkPasswordStrength(pw) {
  let score = 0;
  if (pw.length >= 8)  score++;
  if (pw.length >= 12) score++;
  if (/[A-Z]/.test(pw)) score++;
  if (/[a-z]/.test(pw)) score++;
  if (/\d/.test(pw))    score++;
  if (/[^A-Za-z0-9]/.test(pw)) score++;
  return score; // 0-6
}

function strengthLabel(score) {
  if (score <= 1) return { text: 'Very Weak',  color: '#FF3B3B', pct: 16 };
  if (score === 2) return { text: 'Weak',       color: '#FF6B00', pct: 32 };
  if (score === 3) return { text: 'Fair',       color: '#FFB800', pct: 50 };
  if (score === 4) return { text: 'Good',       color: '#00B341', pct: 66 };
  if (score === 5) return { text: 'Strong',     color: '#0070F3', pct: 83 };
  return { text: 'Very Strong', color: '#6C63FF', pct: 100 };
}

document.querySelectorAll('input[data-pw-strength]').forEach(input => {
  const fill  = document.getElementById('pw-fill');
  const label = document.getElementById('pw-label');
  if (!fill || !label) return;

  input.addEventListener('input', () => {
    const score = checkPasswordStrength(input.value);
    const info  = strengthLabel(score);
    fill.style.width      = info.pct + '%';
    fill.style.background = info.color;
    label.textContent     = input.value.length ? info.text : '';
    label.style.color     = info.color;
  });
});

// ---- Admin ID format ----------------------------------------
(function () {
  const adminIdInput = document.getElementById('admin_id');
  const adminIdError = document.getElementById('admin_id_error');
  if (!adminIdInput) return;

  const pattern = /^[A-Za-z]-\d{4}-\d{4}-[A-Za-z]-\d{4}-\d{4}-[A-Za-z]$/;

  adminIdInput.addEventListener('input', () => {
    const val = adminIdInput.value.trim();
    if (val.length === 0) {
      adminIdInput.classList.remove('is-invalid', 'is-valid');
      if (adminIdError) adminIdError.classList.remove('visible');
      return;
    }
    if (pattern.test(val)) {
      adminIdInput.classList.remove('is-invalid');
      adminIdInput.classList.add('is-valid');
      if (adminIdError) adminIdError.classList.remove('visible');
    } else {
      adminIdInput.classList.remove('is-valid');
      adminIdInput.classList.add('is-invalid');
      if (adminIdError) adminIdError.classList.add('visible');
    }
  });

  // Auto-insert dashes
  adminIdInput.addEventListener('keydown', function(e) {
    const positions = [1, 6, 11, 13, 18, 23]; // dash positions
    const val = this.value;
    if (e.key !== 'Backspace' && positions.includes(val.length)) {
      this.value += '-';
    }
  });
})();

// ---- Register form validation --------------------------------
(function () {
  const form = document.getElementById('register-form');
  if (!form) return;

  const rules = {
    first_name:   { required: true, minLen: 2, label: 'First name' },
    last_name:    { required: true, minLen: 2, label: 'Last name' },
    email:        { required: true, email: true, label: 'Email' },
    password:     { required: true, minLen: 8, label: 'Password' },
    password2:    { required: true, match: 'password', label: 'Confirm password' },
    phone:        { required: true, phone: true, label: 'Phone number' },
    age:          { required: true, min: 10, max: 30, label: 'Age' },
    school_name:  { required: true, minLen: 2, label: 'School name' },
  };

  function showError(name, msg) {
    const input = form.querySelector(`[name="${name}"]`);
    const error = form.querySelector(`#err_${name}`);
    if (input) input.classList.add('is-invalid');
    if (error) { error.textContent = msg; error.classList.add('visible'); }
  }
  function clearError(name) {
    const input = form.querySelector(`[name="${name}"]`);
    const error = form.querySelector(`#err_${name}`);
    if (input) { input.classList.remove('is-invalid'); input.classList.add('is-valid'); }
    if (error) error.classList.remove('visible');
  }

  form.addEventListener('submit', e => {
    let valid = true;

    Object.entries(rules).forEach(([name, rule]) => {
      const input = form.querySelector(`[name="${name}"]`);
      if (!input) return;
      const val = input.value.trim();

      if (rule.required && !val) {
        showError(name, `${rule.label} is required.`);
        valid = false; return;
      }
      if (rule.minLen && val.length < rule.minLen) {
        showError(name, `${rule.label} must be at least ${rule.minLen} characters.`);
        valid = false; return;
      }
      if (rule.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
        showError(name, 'Enter a valid email address.');
        valid = false; return;
      }
      if (rule.phone && !/^[+\d\s\-()]{7,20}$/.test(val)) {
        showError(name, 'Enter a valid phone number.');
        valid = false; return;
      }
      if (rule.match) {
        const other = form.querySelector(`[name="${rule.match}"]`);
        if (other && val !== other.value.trim()) {
          showError(name, 'Passwords do not match.');
          valid = false; return;
        }
      }
      if (rule.min !== undefined && Number(val) < rule.min) {
        showError(name, `${rule.label} must be at least ${rule.min}.`);
        valid = false; return;
      }
      if (rule.max !== undefined && Number(val) > rule.max) {
        showError(name, `${rule.label} must be at most ${rule.max}.`);
        valid = false; return;
      }
      clearError(name);
    });

    if (!valid) e.preventDefault();
  });

  // Live clear errors
  form.querySelectorAll('input, select').forEach(el => {
    el.addEventListener('input', () => {
      el.classList.remove('is-invalid');
      const err = form.querySelector(`#err_${el.name}`);
      if (err) err.classList.remove('visible');
    });
  });
})();

// ---- Year filter validation ---------------------------------
(function () {
  const filterForm = document.getElementById('filter-form');
  if (!filterForm) return;

  filterForm.addEventListener('submit', e => {
    const form   = filterForm.querySelector('[name="form"]').value;
    const type   = filterForm.querySelector('[name="exam_type"]').value;
    const year   = filterForm.querySelector('[name="year"]').value;
    if (!form || !type || !year) {
      e.preventDefault();
      alert('Please select Form, Exam Type and Year to filter examinations.');
    }
  });

  // Allow clear/reset without validation
  const resetBtn = filterForm.querySelector('.filter-reset');
  resetBtn && resetBtn.addEventListener('click', () => {
    filterForm.querySelectorAll('select').forEach(s => s.value = '');
    filterForm.submit();
  });
})();
