/* ============================================================
   Nass Media World — Main Public JS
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

  // ── NAVBAR SCROLL EFFECT ──────────────────────────────────
  const navbar = document.getElementById('nm-navbar');
  if (navbar) {
    const onScroll = () => {
      navbar.classList.toggle('scrolled', window.scrollY > 60);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ── MOBILE MENU AUTO-CLOSE ────────────────────────────────
  const navbarCollapse = document.getElementById('nmNav');
  const navbarToggler = document.querySelector('.navbar-toggler');
  if (navbarCollapse && navbarToggler) {
    navbarCollapse.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 992 && navbarCollapse.classList.contains('show')) {
          navbarToggler.click();
        }
      });
    });
  }

  // ── SCROLL REVEAL ─────────────────────────────────────────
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

  // ── HERO BG LOADED ────────────────────────────────────────
  document.querySelectorAll('.nm-hero-bg').forEach(el => {
    const img = el.style.backgroundImage;
    if (img) {
      const src = img.replace(/url\(["']?(.*?)["']?\)/i, '$1');
      const image = new Image();
      image.onload = () => el.classList.add('loaded');
      image.src = src;
    } else {
      el.classList.add('loaded');
    }
  });

  // ── PORTFOLIO FILTER ──────────────────────────────────────
  const filterBtns = document.querySelectorAll('.nm-filter-btn');
  const portfolioItems = document.querySelectorAll('[data-category]');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.dataset.filter;
      portfolioItems.forEach(item => {
        const cat = item.dataset.category;
        const show = filter === 'all' || cat === filter;
        item.style.transition = 'opacity 0.3s, transform 0.3s';
        if (show) {
          item.style.opacity = '1';
          item.style.transform = 'scale(1)';
          item.style.display = '';
        } else {
          item.style.opacity = '0';
          item.style.transform = 'scale(0.95)';
          setTimeout(() => {
            if (btn.dataset.filter !== 'all' && item.dataset.category !== btn.dataset.filter) {
              item.style.display = 'none';
            }
          }, 300);
        }
      });
    });
  });

  // ── LIGHTBOX / VIDEO MODAL ────────────────────────────────
  const lightboxModal = document.getElementById('nm-lightbox-modal');
  if (lightboxModal) {
    const lbVideo = document.getElementById('nm-lightbox-video');
    const lbImage = document.getElementById('nm-lightbox-img');
    const lbTitle = document.getElementById('nm-lightbox-title');
    const lbYt    = document.getElementById('nm-lightbox-yt');
    const lbYtCont = document.getElementById('nm-lightbox-yt-container');

    const getYoutubeId = (url) => {
      const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
      const match = url.match(regExp);
      return (match && match[2].length === 11) ? match[2] : null;
    };

    document.querySelectorAll('[data-lightbox]').forEach(trigger => {
      trigger.addEventListener('click', () => {
        const type = trigger.dataset.type || 'image';
        const src  = trigger.dataset.src;
        const poster = trigger.dataset.poster || '';
        const title  = trigger.dataset.title || '';

        if (lbTitle) lbTitle.textContent = title;

        // Hide all
        if (lbVideo) lbVideo.classList.add('d-none');
        if (lbImage) lbImage.classList.add('d-none');
        if (lbYtCont) lbYtCont.classList.add('d-none');

        if (type === 'video') {
          const ytId = getYoutubeId(src);
          if (ytId && lbYt) {
            lbYt.src = `https://www.youtube.com/embed/${ytId}?autoplay=1`;
            if (lbYtCont) lbYtCont.classList.remove('d-none');
          } else if (lbVideo) {
            lbVideo.src = src;
            lbVideo.poster = poster;
            lbVideo.classList.remove('d-none');
            lbVideo.play();
          }
        } else if (lbImage) {
          lbImage.src = src;
          lbImage.alt = title;
          lbImage.classList.remove('d-none');
        }

        const modal = bootstrap.Modal.getOrCreateInstance(lightboxModal);
        modal.show();
      });
    });

    // Pause video on close
    lightboxModal.addEventListener('hide.bs.modal', () => {
      if (lbVideo) { lbVideo.pause(); lbVideo.src = ''; }
      if (lbYt) { lbYt.src = ''; }
    });
  }

  // ── HERO SLIDER (Simple) ──────────────────────────────────
  const heroSlider = document.getElementById('nm-hero-slider');
  if (heroSlider) {
    const slides = heroSlider.querySelectorAll('.nm-slide');
    let current = 0;
    const show = (idx) => {
      slides.forEach((s, i) => {
        s.classList.toggle('active', i === idx);
      });
    };
    if (slides.length > 1) {
      show(0);
      setInterval(() => {
        current = (current + 1) % slides.length;
        show(current);
      }, 6000);
    }
  }

  // ── COUNTER ANIMATION ─────────────────────────────────────
  const counters = document.querySelectorAll('.nm-counter');
  if (counters.length) {
    const countObserver = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const el = e.target;
          const target = +el.dataset.target;
          const duration = 2000;
          const step = target / (duration / 16);
          let current = 0;
          const timer = setInterval(() => {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = Math.floor(current).toLocaleString();
          }, 16);
          countObserver.unobserve(el);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(c => countObserver.observe(c));
  }

  // ── FORM AJAX SUBMISSION ──────────────────────────────────
  document.querySelectorAll('.nm-ajax-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('[type=submit]');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending…';

      const formData = new FormData(form);
      try {
        const res = await fetch(form.action, { method: 'POST', body: formData });
        const data = await res.json();
        showToast(data.message || 'Done!', data.success ? 'success' : 'error');
        if (data.success) {
          form.reset();
          // Show success state
          const successEl = form.querySelector('.nm-form-success');
          if (successEl) {
            form.style.display = 'none';
            successEl.classList.remove('d-none');
          }
        }
      } catch(err) {
        showToast('Network error. Please try again.', 'error');
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalText;
      }
    });
  });

  // ── TOAST NOTIFICATION ────────────────────────────────────
  window.showToast = function(message, type = 'success', duration = 4000) {
    const container = document.getElementById('nm-toast-container');
    if (!container) return;

    const icons = { success: '✓', error: '✕', warning: '!' };
    const colors = { success: '#22c55e', error: '#e50914', warning: '#eab308' };

    const toast = document.createElement('div');
    toast.className = `nm-toast ${type}`;
    toast.innerHTML = `
      <span style="color:${colors[type] || colors.success};font-weight:700;font-size:1rem">${icons[type] || '✓'}</span>
      <span>${message}</span>
    `;
    container.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(20px)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  };

  // ── LAZY LOAD IMAGES ─────────────────────────────────────
  const lazyImages = document.querySelectorAll('img[data-src]');
  if (lazyImages.length && 'IntersectionObserver' in window) {
    const imgObserver = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const img = e.target;
          img.src = img.dataset.src;
          img.removeAttribute('data-src');
          imgObserver.unobserve(img);
        }
      });
    }, { rootMargin: '200px' });
    lazyImages.forEach(img => imgObserver.observe(img));
  }

  // ── SMOOTH ACTIVE NAV ─────────────────────────────────────
  const currentHref = window.location.href;
  document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
    if (link.href === currentHref) link.classList.add('active');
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
    }, 600);

    inputs.forEach(input => {
      if (input.tagName === 'SELECT') {
        input.addEventListener('change', () => form.submit());
      } else {
        input.addEventListener('input', autoSubmit);
      }
    });
  });

})();
