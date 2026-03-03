/* ============================================================
   Nass Media World — Admin Panel JS
   ============================================================ */

(function() {
  'use strict';

  // ── THEME SWITCHER ────────────────────────────────────────
  const themeToggle = document.getElementById('nm-theme-toggle');
  const currentTheme = localStorage.getItem('nm-theme') || 'dark';

  const applyTheme = (theme) => {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('nm-theme', theme);
    if (themeToggle) {
      const icon = themeToggle.querySelector('i');
      if (icon) {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
      }
    }
  };

  applyTheme(currentTheme);

  if (themeToggle) {
    themeToggle.addEventListener('click', (e) => {
      e.preventDefault();
      const newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(newTheme);
    });
  }

  // ── SIDEBAR TOGGLE (Mobile) ───────────────────────────────
  const sidebar = document.getElementById('nm-sidebar');
  const toggleBtn = document.getElementById('nm-sidebar-toggle');
  
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      sidebar.classList.toggle('open');
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
      if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== toggleBtn) {
        sidebar.classList.remove('open');
      }
    });
  }

  // ── SCROLL REVEAL (Shared with public) ─────────────────────
  const revealEls = document.querySelectorAll('.nm-reveal, .nm-stagger');
  if (revealEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          observer.unobserve(e.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => observer.observe(el));
  }

  // ── TOAST NOTIFICATIONS ──────────────────────────────────
  window.showToast = function(message, type = 'success') {
    const container = document.getElementById('nm-toast-container');
    if (!container) return;
    
    const toast = document.createElement('div');
    toast.className = `nm-toast nm-toast-${type}`;
    toast.innerHTML = `
      <div class="nm-toast-icon">
        <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
      </div>
      <div class="nm-toast-body">${message}</div>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => toast.remove(), 400);
    }, 4000);
  };

  // ── IMAGE PREVIEW ─────────────────────────────────────────
  document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function() {
      const file = this.files[0];
      if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        const preview = this.parentElement.querySelector('img');
        if (preview) {
          reader.onload = (e) => preview.src = e.target.result;
          reader.readAsDataURL(file);
        }
      }
    });
  });

  // ── AUTO SEARCH / LIVE FILTERS ────────────────────────────
  const searchForms = document.querySelectorAll('.nm-auto-search');
  
  const debounce = (func, wait) => {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  };

  searchForms.forEach(form => {
    const inputs = form.querySelectorAll('input[type="text"], select');
    const autoSubmit = debounce(() => {
      form.submit();
    }, 500);

    inputs.forEach(input => {
      if (input.tagName === 'SELECT') {
        input.addEventListener('change', () => form.submit());
      } else {
        input.addEventListener('input', autoSubmit);
      }
    });

    // Prevent enter key from double submitting if needed, 
    // but default behavior is fine.
  });

})();
