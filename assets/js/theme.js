(function () {
  const cko = window.ckoTheme || {};
  const text = cko.text || {};

  const toggle = document.querySelector('.menu-toggle');
  if (toggle) {
    const setMenu = (open) => {
      document.body.classList.toggle('menu-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? text.closeMenu : text.openMenu);
    };
    toggle.addEventListener('click', () => setMenu(!document.body.classList.contains('menu-open')));
    document.querySelectorAll('.header-nav a').forEach((link) => link.addEventListener('click', () => setMenu(false)));
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && document.body.classList.contains('menu-open')) {
        setMenu(false);
        toggle.focus();
      }
    });
    window.matchMedia('(min-width: 901px)').addEventListener('change', () => setMenu(false));
  }

  document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = Array.from(slider.querySelectorAll('.slide'));
    const dots = Array.from(slider.querySelectorAll('.slider-dot'));
    const pause = slider.querySelector('.slider-pause');
    let current = 0;
    let timer = null;

    const show = (index) => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === current);
        slide.toggleAttribute('aria-hidden', i !== current);
        if (i !== current) slide.setAttribute('aria-hidden', 'true');
      });
      dots.forEach((dot, i) => {
        dot.classList.toggle('is-active', i === current);
        if (i === current) dot.setAttribute('aria-current', 'true');
        else dot.removeAttribute('aria-current');
      });
    };
    const play = (on) => {
      window.clearInterval(timer);
      timer = on ? window.setInterval(() => show(current + 1), 5000) : null;
      pause.classList.toggle('is-paused', !on);
      pause.setAttribute('aria-label', on ? text.pause : text.play);
    };

    pause.addEventListener('click', () => play(!timer));
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); play(false); }));
    show(0);
    play(!window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  });

  document.querySelectorAll('.cko-load-more').forEach((button) => {
    button.addEventListener('click', async () => {
      const wrapper = button.closest('.cko-news');
      const page = Number(wrapper.dataset.page) + 1;
      button.disabled = true;
      button.textContent = text.loading;
      try {
        const response = await fetch(cko.ajaxUrl, {
          method: 'POST',
          body: new URLSearchParams({
            action: 'cko_load_more_posts',
            page: String(page),
            posts_per_page: wrapper.dataset.perPage,
            lang: wrapper.dataset.lang,
            project: wrapper.dataset.project,
            kind: wrapper.dataset.kind,
          }),
        });
        const result = await response.json();
        const grid = wrapper.querySelector('.news-grid');
        const before = grid.children.length;
        grid.insertAdjacentHTML('beforeend', result.data.html);
        wrapper.dataset.page = String(page);
        grid.children[before]?.querySelector('h3 a')?.focus();
        if (!result.data.has_more) {
          button.remove();
          return;
        }
      } catch (error) {
        // Dugme ostaje, pa može ponovo da se klikne.
      }
      button.disabled = false;
      button.textContent = text.loadMore;
    });
  });

  // Kolačići analitike se uključuju tek posle pristanka. Izbor važi godinu dana.
  // Početno stanje postavlja models/theme-consent.php u zaglavlju.
  const banner = document.querySelector('.cookie-banner');
  if (banner) {
    const storageKey = 'cko_consent';
    const gaId = banner.dataset.ga;

    const readChoice = () => {
      try {
        const saved = JSON.parse(localStorage.getItem(storageKey));
        return saved && Date.now() - saved.time < 365 * 864e5 ? saved.choice : '';
      } catch (error) {
        return '';
      }
    };
    const allowAnalytics = () => {
      if (!gaId || !window.gtag) return;
      const wasOff = window[`ga-disable-${gaId}`];
      window[`ga-disable-${gaId}`] = false;
      window.gtag('consent', 'update', { analytics_storage: 'granted' });
      if (wasOff) window.gtag('event', 'page_view');
    };
    const stopAnalytics = () => {
      if (!gaId || !window.gtag) return;
      window.gtag('consent', 'update', { analytics_storage: 'denied' });
      window[`ga-disable-${gaId}`] = true;
      removeAnalyticsCookies();
    };
    const removeAnalyticsCookies = () => {
      const host = location.hostname.replace(/^www\./, '');
      document.cookie.split(';').map((item) => item.split('=')[0].trim()).filter((name) => /^_ga/.test(name)).forEach((name) => {
        ['', `;domain=${location.hostname}`, `;domain=.${host}`].forEach((domain) => {
          document.cookie = `${name}=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/${domain}`;
        });
      });
    };

    banner.querySelectorAll('[data-consent]').forEach((button) => {
      button.addEventListener('click', () => {
        const choice = button.dataset.consent;
        try {
          localStorage.setItem(storageKey, JSON.stringify({ choice, time: Date.now() }));
        } catch (error) {
          // Bez skladišta izbor važi samo za ovu stranicu.
        }
        banner.hidden = true;
        if (choice === 'yes') allowAnalytics();
        else stopAnalytics();
      });
    });
    document.querySelector('.cookie-open')?.addEventListener('click', () => {
      banner.hidden = false;
      banner.querySelector('button').focus();
    });

    if (!readChoice()) banner.hidden = false;
  }
})();
