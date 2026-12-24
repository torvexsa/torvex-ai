document.addEventListener('DOMContentLoaded', () => {
  // Mobile menu toggle
  const toggleBtn = document.querySelector('.menu-toggle');
  const mainMenu = document.getElementById('mainMenu');
  if (toggleBtn && mainMenu) {
    toggleBtn.addEventListener('click', () => {
      const open = mainMenu.classList.toggle('is-open');
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Incident Intelligence Tabbed Showcase
  const tabs = document.querySelectorAll('.vplay__tab');
  const panels = document.querySelectorAll('.vplay__panel');
  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const targetId = tab.getAttribute('aria-controls');
      tabs.forEach((t) => {
        t.classList.remove('is-active');
        t.setAttribute('aria-selected', 'false');
      });
      panels.forEach((p) => {
        p.hidden = true;
      });
      tab.classList.add('is-active');
      tab.setAttribute('aria-selected', 'true');
      const target = document.getElementById(targetId);
      if (target) target.hidden = false;
    });
  });

  // Simulate triage replay progress bar
  document.querySelectorAll('.audio__play').forEach((btn) => {
    btn.addEventListener('click', () => {
      const panel = btn.closest('.vplay__panel');
      const bar = panel?.querySelector('.vplay__bar span');
      if (!bar) return;
      bar.style.width = '12%';
      setTimeout(() => { bar.style.width = '100%'; }, 120);
    });
  });

  // Monthly / Yearly Pricing Switch
  const billingBtns = document.querySelectorAll('[data-billing] [data-period]');
  billingBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const period = btn.getAttribute('data-period');
      billingBtns.forEach((b) => {
        b.classList.remove('is-active');
        b.setAttribute('aria-pressed', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-pressed', 'true');

      document.querySelectorAll('[data-month][data-year]').forEach((el) => {
        el.textContent = el.getAttribute(`data-${period}`);
      });
    });
  });

  // AJAX Form Submission (Demo Request & Newsletter)
  document.querySelectorAll('form[data-ajax]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msgEl = form.querySelector('[data-form-msg]') || form.parentElement.querySelector('[data-form-msg]');
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(form),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          if (msgEl) {
            msgEl.textContent = data.message;
            msgEl.className = 'form-msg is-ok';
          }
          form.reset();
        } else {
          const err = data.message || 'Please check your input and try again.';
          if (msgEl) {
            msgEl.textContent = err;
            msgEl.className = 'form-msg is-err';
          }
        }
      } catch {
        if (msgEl) {
          msgEl.textContent = 'Network error. Please try again.';
          msgEl.className = 'form-msg is-err';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  });
});
