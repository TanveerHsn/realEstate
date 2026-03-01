/**
 * UrbanNest Realty — main.js
 * Handles: navigation, hero search, AOS, Swiper, counter animation,
 *          filter tabs, AJAX property search, contact forms, mortgage calc.
 */

(function ($) {
  'use strict';

  /* -------------------------------------------------------
     HELPERS
  ------------------------------------------------------- */
  const el  = id  => document.getElementById(id);
  const qs  = sel => document.querySelector(sel);
  const qsa = sel => document.querySelectorAll(sel);

  /* -------------------------------------------------------
     1. AOS (Animate On Scroll) Init
  ------------------------------------------------------- */
  function initAOS() {
    if (typeof AOS === 'undefined') return;
    AOS.init({
      duration: 700,
      easing:   'ease-out-cubic',
      once:     true,
      offset:   60,
    });
  }

  /* -------------------------------------------------------
     2. STICKY HEADER + TOPBAR HEIGHT OFFSET
  ------------------------------------------------------- */
  function initHeader() {
    const header  = qs('.site-header');
    const topbar  = qs('.topbar');
    if (!header) return;

    const updateOffset = () => {
      const tb = topbar ? topbar.getBoundingClientRect().bottom : 0;
      document.documentElement.style.setProperty(
        '--topbar-actual-height',
        Math.max(0, tb) + 'px'
      );
    };

    const onScroll = () => {
      header.classList.toggle('scrolled', window.scrollY > 40);
      updateOffset();
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* -------------------------------------------------------
     3. MOBILE NAVIGATION
  ------------------------------------------------------- */
  function initMobileNav() {
    const toggle  = el('menuToggle');
    const overlay = el('mobileNavOverlay');
    const close   = el('mobileNavClose');
    if (!toggle || !overlay) return;

    const open  = () => { overlay.classList.add('open'); toggle.classList.add('open'); toggle.setAttribute('aria-expanded', 'true'); document.body.style.overflow = 'hidden'; };
    const close_ = () => { overlay.classList.remove('open'); toggle.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; };

    toggle.addEventListener('click', () => overlay.classList.contains('open') ? close_() : open());
    if (close) close.addEventListener('click', close_);
    overlay.addEventListener('click', e => { if (e.target === overlay) close_(); });

    // Keyboard trap
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close_(); });
  }

  /* -------------------------------------------------------
     4. HEADER SEARCH TOGGLE
  ------------------------------------------------------- */
  function initSearchToggle() {
    const btn    = el('searchToggle');
    const search = el('headerSearch');
    if (!btn || !search) return;

    btn.addEventListener('click', () => {
      const open = search.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) setTimeout(() => search.querySelector('input')?.focus(), 300);
    });

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        search.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* -------------------------------------------------------
     5. HERO SEARCH TABS
  ------------------------------------------------------- */
  function initHeroSearchTabs() {
    const tabs     = qsa('.search-tab');
    const tabInput = el('searchTabInput');
    if (!tabs.length) return;

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        if (tabInput) tabInput.value = tab.dataset.tab;
      });
    });
  }

  /* -------------------------------------------------------
     6. PRICE RANGE SELECT → hidden min/max inputs
  ------------------------------------------------------- */
  function initPriceRange() {
    const sel = el('priceRangeSelect');
    const min = el('minPrice');
    const max = el('maxPrice');
    if (!sel || !min || !max) return;

    sel.addEventListener('change', () => {
      const [lo, hi] = sel.value ? sel.value.split('-') : ['', ''];
      min.value = lo || '';
      max.value = hi || '';
    });
  }

  /* -------------------------------------------------------
     7. COUNTER ANIMATION (hero stats)
  ------------------------------------------------------- */
  function initCounters() {
    const counters = qsa('[data-count]');
    if (!counters.length) return;

    const animateCount = (el) => {
      const target  = parseInt(el.dataset.count, 10);
      const duration = 1800;
      const step     = target / (duration / 16);
      let current    = 0;

      const tick = () => {
        current = Math.min(current + step, target);
        el.textContent = Math.floor(current).toLocaleString();
        if (current < target) requestAnimationFrame(tick);
        else el.textContent = target.toLocaleString();
      };

      requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.dataset.animated) {
          entry.target.dataset.animated = '1';
          animateCount(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(c => observer.observe(c));
  }

  /* -------------------------------------------------------
     8. PROPERTY FILTER TABS (Homepage Featured)
  ------------------------------------------------------- */
  function initFilterTabs() {
    const tabs  = qsa('.filter-tab');
    const items = qsa('.properties-grid__item');
    if (!tabs.length) return;

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const filter = tab.dataset.filter;

        items.forEach(item => {
          const show = filter === '*' || item.classList.contains(filter.replace('.', ''));
          item.style.display  = show ? '' : 'none';
          item.style.opacity  = show ? '1' : '0';
          item.style.transform = show ? 'none' : 'scale(0.95)';
        });
      });
    });
  }

  /* -------------------------------------------------------
     9. AJAX PROPERTY SEARCH
  ------------------------------------------------------- */
  function initAjaxSearch() {
    const form       = el('ajaxSearchForm');
    const resultsEl  = el('ajaxResults');
    const countEl    = el('resultsCount');
    const loaderEl   = el('ajaxLoader');
    const pagerEl    = el('ajaxPagination');
    if (!form || !resultsEl) return;

    let currentPage = 1;

    const getFormData = (paged = 1) => {
      const fd = new FormData(form);
      const data = { action: 'urbannest_search', nonce: urbanNest.nonce, paged };
      fd.forEach((val, key) => { if (val) data[key] = val; });
      return data;
    };

    const doSearch = (paged = 1) => {
      currentPage = paged;
      resultsEl.style.opacity = '0.4';
      if (loaderEl) loaderEl.style.display = 'flex';

      $.ajax({
        url:  urbanNest.ajaxUrl,
        type: 'POST',
        data: getFormData(paged),
        success(res) {
          if (loaderEl) loaderEl.style.display = 'none';
          resultsEl.style.opacity = '1';
          if (res.success) {
            resultsEl.innerHTML = res.data.html;
            if (countEl) countEl.textContent = res.data.found;
            buildPagination(paged, res.data.max_pages);
            AOS && AOS.refresh();
          }
        },
        error() {
          if (loaderEl) loaderEl.style.display = 'none';
          resultsEl.style.opacity = '1';
          resultsEl.innerHTML = '<div class="no-results"><p>Search failed. Please try again.</p></div>';
        }
      });
    };

    const buildPagination = (current, max) => {
      if (!pagerEl || max <= 1) { if (pagerEl) pagerEl.innerHTML = ''; return; }
      let html = '';
      for (let p = 1; p <= max; p++) {
        if (p === current) {
          html += `<span class="page-numbers current">${p}</span>`;
        } else if (p === 1 || p === max || Math.abs(p - current) <= 1) {
          html += `<button class="page-numbers" data-page="${p}">${p}</button>`;
        } else if (Math.abs(p - current) === 2) {
          html += `<span class="page-numbers dots">…</span>`;
        }
      }
      pagerEl.innerHTML = html;

      pagerEl.querySelectorAll('[data-page]').forEach(btn => {
        btn.addEventListener('click', () => {
          doSearch(parseInt(btn.dataset.page, 10));
          document.querySelector('.archive-main')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
      });
    };

    form.addEventListener('submit', e => {
      e.preventDefault();
      doSearch(1);
    });

    // Auto-search on change (filters)
    form.querySelectorAll('select').forEach(sel => {
      sel.addEventListener('change', () => doSearch(1));
    });
  }

  /* -------------------------------------------------------
     10. SWIPERS
  ------------------------------------------------------- */
  function initSwipers() {
    if (typeof Swiper === 'undefined') return;

    // Testimonials
    const testimonialsEl = qs('.testimonials-swiper');
    if (testimonialsEl) {
      new Swiper(testimonialsEl, {
        slidesPerView:  1,
        spaceBetween:   24,
        loop:           true,
        autoplay:       { delay: 5000, disableOnInteraction: false },
        pagination:     { el: testimonialsEl.querySelector('.swiper-pagination'), clickable: true },
        navigation:     {
          nextEl: testimonialsEl.querySelector('.swiper-button-next'),
          prevEl: testimonialsEl.querySelector('.swiper-button-prev'),
        },
        breakpoints: {
          640:  { slidesPerView: 1.2 },
          900:  { slidesPerView: 2 },
          1200: { slidesPerView: 3 },
        },
        a11y: {
          prevSlideMessage: 'Previous testimonial',
          nextSlideMessage: 'Next testimonial',
        },
      });
    }

    // Property Gallery (single page)
    const galleryEl = qs('.property-gallery-swiper');
    const thumbEl   = qs('.gallery-thumb-swiper');
    if (galleryEl && thumbEl) {
      const thumbs = new Swiper(thumbEl, {
        slidesPerView: 5,
        spaceBetween:  8,
        freeMode:      true,
        watchSlidesProgress: true,
      });
      new Swiper(galleryEl, {
        spaceBetween:  10,
        navigation:    { nextEl: '.gallery-btn-next', prevEl: '.gallery-btn-prev' },
        thumbs:        { swiper: thumbs },
      });
    }

    // Related properties slider
    const relatedEl = qs('.related-properties-swiper');
    if (relatedEl) {
      new Swiper(relatedEl, {
        slidesPerView:  1.1,
        spaceBetween:   16,
        breakpoints: {
          640:  { slidesPerView: 2.1 },
          1024: { slidesPerView: 3 },
        },
        navigation: {
          nextEl: '.related-next',
          prevEl: '.related-prev',
        },
      });
    }
  }

  /* -------------------------------------------------------
     11. FAVOURITE (Save) TOGGLE
  ------------------------------------------------------- */
  function initFavourites() {
    document.addEventListener('click', e => {
      const btn = e.target.closest('.property-card__fav');
      if (!btn) return;
      btn.classList.toggle('saved');
      const id      = btn.dataset.id;
      const saved   = JSON.parse(localStorage.getItem('un_saved') || '[]');
      const idx     = saved.indexOf(id);
      if (idx === -1) saved.push(id);
      else saved.splice(idx, 1);
      localStorage.setItem('un_saved', JSON.stringify(saved));

      // Animate
      btn.style.transform = 'scale(1.4)';
      setTimeout(() => { btn.style.transform = ''; }, 200);
    });

    // Restore saved state on page load
    const saved = JSON.parse(localStorage.getItem('un_saved') || '[]');
    qsa('.property-card__fav').forEach(btn => {
      if (saved.includes(btn.dataset.id)) btn.classList.add('saved');
    });
  }

  /* -------------------------------------------------------
     12. SCROLL TO TOP
  ------------------------------------------------------- */
  function initScrollTop() {
    const btn = el('scrollTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
      btn.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });

    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* -------------------------------------------------------
     13. CONTACT FORM (main contact page)
  ------------------------------------------------------- */
  function initContactForm() {
    const form = el('contactForm');
    if (!form) return;

    form.addEventListener('submit', async e => {
      e.preventDefault();
      const submitBtn = form.querySelector('[type="submit"]');
      const msgEl     = el('contactFormMessage');
      const btnText   = submitBtn.querySelector('.btn-text');
      const btnLoad   = submitBtn.querySelector('.btn-loading');

      submitBtn.disabled = true;
      if (btnText) btnText.hidden = true;
      if (btnLoad) btnLoad.hidden = false;

      const data = {
        action:  'urbannest_contact',
        nonce:   urbanNest.nonce,
        name:    form.querySelector('[name="name"]')?.value,
        email:   form.querySelector('[name="email"]')?.value,
        phone:   form.querySelector('[name="phone"]')?.value,
        subject: form.querySelector('[name="subject"]')?.value,
        message: form.querySelector('[name="message"]')?.value,
      };

      try {
        const res = await $.post(urbanNest.ajaxUrl, data);
        const cls = res.success ? 'success' : 'error';
        if (msgEl) {
          msgEl.textContent  = res.data.message;
          msgEl.className    = 'form-message ' + cls;
          msgEl.hidden       = false;
        }
        if (res.success) form.reset();
      } catch {
        if (msgEl) {
          msgEl.textContent = 'Unexpected error. Please try again.';
          msgEl.className   = 'form-message error';
          msgEl.hidden      = false;
        }
      } finally {
        submitBtn.disabled = false;
        if (btnText) btnText.hidden = false;
        if (btnLoad) btnLoad.hidden = true;
      }
    });
  }

  /* -------------------------------------------------------
     14. QUICK INQUIRY FORM (CTA section)
  ------------------------------------------------------- */
  function initQuickInquiryForm() {
    const form    = el('quickInquiryForm');
    const msgEl   = el('quickFormMessage');
    const submitBtn = el('quickInquirySubmit');
    if (!form) return;

    form.addEventListener('submit', async e => {
      e.preventDefault();
      submitBtn.disabled = true;
      submitBtn.querySelector('.btn-text').hidden  = true;
      submitBtn.querySelector('.btn-loading').hidden = false;

      const data = {
        action:  'urbannest_contact',
        nonce:   urbanNest.nonce,
        name:    form.querySelector('[name="name"]')?.value,
        email:   form.querySelector('[name="email"]')?.value,
        phone:   form.querySelector('[name="phone"]')?.value,
        subject: form.querySelector('[name="subject"]')?.value + ' (Budget: ' + (form.querySelector('[name="budget"]')?.value || 'N/A') + ')',
        message: form.querySelector('[name="message"]')?.value || 'Quick inquiry via CTA form.',
      };

      try {
        const res = await $.post(urbanNest.ajaxUrl, data);
        if (msgEl) {
          msgEl.textContent = res.data.message;
          msgEl.className   = 'quick-form__message ' + (res.success ? 'success' : 'error');
          msgEl.hidden      = false;
        }
        if (res.success) form.reset();
      } catch {
        if (msgEl) {
          msgEl.textContent = 'Unexpected error. Please call us directly.';
          msgEl.className   = 'quick-form__message error';
          msgEl.hidden      = false;
        }
      } finally {
        submitBtn.disabled = false;
        submitBtn.querySelector('.btn-text').hidden  = false;
        submitBtn.querySelector('.btn-loading').hidden = true;
      }
    });
  }

  /* -------------------------------------------------------
     15. NEWSLETTER FORMS
  ------------------------------------------------------- */
  function initNewsletterForms() {
    qsa('#newsletterForm, #blogNewsletterForm').forEach(form => {
      form.addEventListener('submit', e => {
        e.preventDefault();
        const email = form.querySelector('[name="email"]')?.value;
        if (!email) return;
        // Swap to success message
        form.innerHTML = '<p style="color:var(--color-gold-light);font-size:.875rem;font-weight:600;padding:.75rem 0;">✓ Subscribed! Check your inbox for a confirmation.</p>';
      });
    });
  }

  /* -------------------------------------------------------
     16. MORTGAGE CALCULATOR
  ------------------------------------------------------- */
  function initMortgageCalc() {
    const form = el('mortgageForm');
    const result = el('mortgageResult');
    if (!form || !result) return;

    const calculate = () => {
      const price    = parseFloat(form.querySelector('#mc_price')?.value || 0);
      const deposit  = parseFloat(form.querySelector('#mc_deposit')?.value || 20);
      const rate     = parseFloat(form.querySelector('#mc_rate')?.value || 4.5);
      const years    = parseFloat(form.querySelector('#mc_years')?.value || 25);

      if (!price || price <= 0) return;

      const principal = price * (1 - deposit / 100);
      const monthlyRate = rate / 100 / 12;
      const n = years * 12;

      const monthly = monthlyRate === 0
        ? principal / n
        : (principal * monthlyRate * Math.pow(1 + monthlyRate, n)) / (Math.pow(1 + monthlyRate, n) - 1);

      result.querySelector('.mortgage-result__amount').textContent = 'AED ' + Math.round(monthly).toLocaleString() + ' / mo';
      result.hidden = false;
    };

    form.querySelectorAll('input, select').forEach(inp => {
      inp.addEventListener('input', calculate);
    });
    form.addEventListener('submit', e => { e.preventDefault(); calculate(); });
  }

  /* -------------------------------------------------------
     17. FILTER SIDEBAR (Archive page)
  ------------------------------------------------------- */
  function initFilterSidebar() {
    // Beds toggle buttons
    qsa('.beds-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const group = btn.closest('.beds-grid');
        group.querySelectorAll('.beds-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const input = group.closest('form')?.querySelector('[name="bedrooms"]');
        if (input) input.value = btn.dataset.value;
      });
    });

    // Clear all filters
    const clearBtn = qs('.filter-clear-btn');
    const sidebarForm = qs('#sidebarFilterForm');
    if (clearBtn && sidebarForm) {
      clearBtn.addEventListener('click', () => {
        sidebarForm.reset();
        qsa('.beds-btn').forEach(b => b.classList.remove('active'));
        sidebarForm.dispatchEvent(new Event('submit'));
      });
    }

    // Mobile filter toggle
    const filterToggle  = el('filterToggle');
    const filterSidebar = qs('.filter-sidebar');
    if (filterToggle && filterSidebar) {
      filterToggle.addEventListener('click', () => {
        filterSidebar.classList.toggle('open');
        filterToggle.setAttribute('aria-expanded', filterSidebar.classList.contains('open') ? 'true' : 'false');
      });
    }
  }

  /* -------------------------------------------------------
     18. VIEW TOGGLE (grid ↔ list)
  ------------------------------------------------------- */
  function initViewToggle() {
    qsa('.view-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        qsa('.view-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const grid = qs('.properties-grid');
        if (grid) grid.dataset.view = btn.dataset.view;
      });
    });
  }

  /* -------------------------------------------------------
     19. SMOOTH SCROLL for # links
  ------------------------------------------------------- */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(link => {
      link.addEventListener('click', e => {
        const target = document.querySelector(link.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        const offset = (qs('.site-header')?.offsetHeight || 72) + 16;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      });
    });
  }

  /* -------------------------------------------------------
     20. HERO SEARCH FORM — parse price range on submit
  ------------------------------------------------------- */
  function initHeroSearchForm() {
    const form = el('heroSearchForm');
    if (!form) return;

    form.addEventListener('submit', () => {
      const priceRangeSel = el('priceRangeSelect');
      if (priceRangeSel && priceRangeSel.value) {
        const [lo, hi] = priceRangeSel.value.split('-');
        el('minPrice').value = lo || '';
        el('maxPrice').value = hi || '';
      }
    });
  }

  /* -------------------------------------------------------
     21. PROPERTY GALLERY LIGHTBOX (single page)
  ------------------------------------------------------- */
  function initGalleryLightbox() {
    const images = qsa('.property-gallery-swiper .swiper-slide img');
    if (!images.length) return;

    // Simple native lightbox — click image to open full-screen overlay
    const overlay = document.createElement('div');
    overlay.id    = 'galleryLightbox';
    Object.assign(overlay.style, {
      position:   'fixed', inset: '0', zIndex: '9999',
      background: 'rgba(0,0,0,.95)',
      display:    'flex', alignItems: 'center', justifyContent: 'center',
      cursor:     'zoom-out', opacity: '0',
      transition: 'opacity 0.25s ease',
    });
    document.body.appendChild(overlay);

    const img = document.createElement('img');
    Object.assign(img.style, { maxWidth: '92vw', maxHeight: '88vh', objectFit: 'contain', borderRadius: '8px' });
    overlay.appendChild(img);

    const closeBtn = document.createElement('button');
    closeBtn.innerHTML = '&times;';
    Object.assign(closeBtn.style, {
      position: 'absolute', top: '1.5rem', right: '1.5rem',
      background: 'none', border: 'none', color: '#fff', fontSize: '2.5rem',
      cursor: 'pointer', lineHeight: '1',
    });
    overlay.appendChild(closeBtn);

    const open  = src => { img.src = src; overlay.style.display = 'flex'; requestAnimationFrame(() => { overlay.style.opacity = '1'; }); };
    const close = ()  => { overlay.style.opacity = '0'; setTimeout(() => { overlay.style.display = 'none'; }, 250); };

    images.forEach(i => {
      i.style.cursor = 'zoom-in';
      i.addEventListener('click', () => open(i.src));
    });

    overlay.addEventListener('click', e => { if (e.target !== img) close(); });
    closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
  }

  /* -------------------------------------------------------
     22. LAZY LOAD IMAGES (fallback for older browsers)
  ------------------------------------------------------- */
  function initLazyLoad() {
    if ('loading' in HTMLImageElement.prototype) return; // native lazy load supported
    const imgs = qsa('img[loading="lazy"]');
    if (!imgs.length) return;

    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const img = e.target;
          img.src = img.dataset.src || img.src;
          observer.unobserve(img);
        }
      });
    });

    imgs.forEach(img => observer.observe(img));
  }

  /* -------------------------------------------------------
     23. ACTIVE NAV LINK HIGHLIGHT
  ------------------------------------------------------- */
  function initActiveNav() {
    const current = window.location.pathname.replace(/\/$/, '');
    qsa('.nav-menu a').forEach(a => {
      const href = a.getAttribute('href')?.replace(/\/$/, '');
      if (href && href !== '' && current.startsWith(href)) {
        a.closest('li')?.classList.add('current-menu-item');
      }
    });
  }

  /* -------------------------------------------------------
     24. HERO PARALLAX (subtle)
  ------------------------------------------------------- */
  function initParallax() {
    const hero = qs('.hero');
    if (!hero || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const onScroll = () => {
      const y = window.scrollY;
      hero.style.backgroundPositionY = `${y * 0.3}px`;
    };

    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* -------------------------------------------------------
     BOOT — DOM Ready
  ------------------------------------------------------- */
  document.addEventListener('DOMContentLoaded', () => {
    initAOS();
    initHeader();
    initMobileNav();
    initSearchToggle();
    initHeroSearchTabs();
    initPriceRange();
    initCounters();
    initFilterTabs();
    initFavourites();
    initScrollTop();
    initContactForm();
    initQuickInquiryForm();
    initNewsletterForms();
    initMortgageCalc();
    initFilterSidebar();
    initViewToggle();
    initSmoothScroll();
    initHeroSearchForm();
    initGalleryLightbox();
    initLazyLoad();
    initActiveNav();
    initParallax();
  });

  // Swipers need Swiper to be loaded — init after window load
  window.addEventListener('load', () => {
    initSwipers();
    initAjaxSearch();
  });

})(jQuery);
