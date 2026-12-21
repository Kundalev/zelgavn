(function () {
  'use strict';

  var docEl = document.documentElement;
  var body = document.body;
  var menu = document.querySelector('[data-menu]');
  var lastFocused = null;

  function lockScroll() {
    docEl.classList.add('is-locked');
  }

  function unlockScroll() {
    if (!document.querySelector('.w-menu.is-open') && !document.querySelector('.w-modal.is-open')) {
      docEl.classList.remove('is-locked');
    }
  }

  function openMenu() {
    if (!menu) return;
    lastFocused = document.activeElement;
    menu.classList.add('is-open');
    menu.setAttribute('aria-hidden', 'false');
    lockScroll();
    var closeBtn = menu.querySelector('[data-menu-close]');
    if (closeBtn) closeBtn.focus();
  }

  function closeMenu() {
    if (!menu) return;
    menu.classList.remove('is-open');
    menu.setAttribute('aria-hidden', 'true');
    unlockScroll();
  }

  function openModal(name) {
    var modal = document.querySelector('.w-modal[data-modal="' + name + '"]');
    if (!modal) return;
    lastFocused = document.activeElement;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    lockScroll();
    var field = modal.querySelector('input, button');
    if (field) field.focus();
  }

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    unlockScroll();
    if (lastFocused && typeof lastFocused.focus === 'function') {
      lastFocused.focus();
    }
  }

  document.querySelectorAll('[data-menu-open]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      closeAllDropdowns();
      openMenu();
    });
  });

  if (menu) {
    menu.querySelectorAll('[data-menu-close]').forEach(function (el) {
      el.addEventListener('click', closeMenu);
    });
  }

  document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      closeMenu();
      closeAllDropdowns();
      openModal(btn.getAttribute('data-modal-open'));
    });
  });

  document.querySelectorAll('.w-modal').forEach(function (modal) {
    modal.querySelectorAll('[data-modal-close]').forEach(function (el) {
      el.addEventListener('click', function () {
        closeModal(modal);
      });
    });
  });

  function closeAllDropdowns() {
    document.querySelectorAll('[data-w-dropdown].is-open').forEach(function (dd) {
      dd.classList.remove('is-open');
      var b = dd.querySelector('[data-w-dropdown-btn]');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
    document.querySelectorAll('[data-w-phone].is-open').forEach(function (p) {
      p.classList.remove('is-open');
      var b = p.querySelector('[data-w-phone-btn]');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
  }

  document.querySelectorAll('[data-w-dropdown]').forEach(function (dd) {
    var btn = dd.querySelector('[data-w-dropdown-btn]');
    if (!btn) return;
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = dd.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      document.querySelectorAll('[data-w-dropdown].is-open').forEach(function (other) {
        if (other !== dd) {
          other.classList.remove('is-open');
          var b = other.querySelector('[data-w-dropdown-btn]');
          if (b) b.setAttribute('aria-expanded', 'false');
        }
      });
    });
  });

  document.querySelectorAll('[data-w-phone]').forEach(function (p) {
    var btn = p.querySelector('[data-w-phone-btn]');
    if (!btn) return;
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = p.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      document.querySelectorAll('[data-w-phone].is-open').forEach(function (other) {
        if (other !== p) {
          other.classList.remove('is-open');
          var b = other.querySelector('[data-w-phone-btn]');
          if (b) b.setAttribute('aria-expanded', 'false');
        }
      });
    });
  });

  document.addEventListener('click', function (e) {
    document.querySelectorAll('[data-w-dropdown].is-open').forEach(function (dd) {
      if (!dd.contains(e.target)) {
        dd.classList.remove('is-open');
        var b = dd.querySelector('[data-w-dropdown-btn]');
        if (b) b.setAttribute('aria-expanded', 'false');
      }
    });
    document.querySelectorAll('[data-w-phone].is-open').forEach(function (p) {
      if (!p.contains(e.target)) {
        p.classList.remove('is-open');
        var b = p.querySelector('[data-w-phone-btn]');
        if (b) b.setAttribute('aria-expanded', 'false');
      }
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var openModalEl = document.querySelector('.w-modal.is-open');
    if (openModalEl) {
      closeModal(openModalEl);
      return;
    }
    if (menu && menu.classList.contains('is-open')) {
      closeMenu();
      return;
    }
    closeAllDropdowns();
  });

  if (menu) {
    menu.querySelectorAll('.w-menu__nav a').forEach(function (a) {
      a.addEventListener('click', function () {
        closeMenu();
      });
    });
  }

  document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
    var isDown = false;
    var moved = false;
    var startX = 0;
    var startLeft = 0;

    carousel.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0) return;
      isDown = true;
      moved = false;
      startX = e.clientX;
      startLeft = carousel.scrollLeft;
      carousel.classList.add('is-dragging');
      if (carousel.setPointerCapture) {
        try { carousel.setPointerCapture(e.pointerId); } catch (err) {}
      }
    });

    carousel.addEventListener('pointermove', function (e) {
      if (!isDown) return;
      var dx = e.clientX - startX;
      if (Math.abs(dx) > 6) moved = true;
      if (moved) {
        carousel.scrollLeft = startLeft - dx;
        e.preventDefault();
      }
    });

    function endDrag(e) {
      if (!isDown) return;
      isDown = false;
      carousel.classList.remove('is-dragging');
      if (carousel.releasePointerCapture) {
        try { carousel.releasePointerCapture(e.pointerId); } catch (err) {}
      }
    }

    carousel.addEventListener('pointerup', endDrag);
    carousel.addEventListener('pointercancel', endDrag);
    carousel.addEventListener('pointerleave', function (e) {
      if (isDown && e.pointerType === 'mouse') endDrag(e);
    });

    carousel.addEventListener('click', function (e) {
      if (moved) {
        e.preventDefault();
        e.stopPropagation();
        moved = false;
      }
    }, true);
  });

  function phoneDigits(value) {
    return value.replace(/\D/g, '');
  }

  function maskPhone(input) {
    var field = input.closest('.w-field');
    var hasPrefix = field && field.classList.contains('w-field--phone');
    var digits = phoneDigits(input.value);

    if (hasPrefix) {
      digits = digits.replace(/^375/, '').slice(0, 9);
      var local = '';
      if (digits.length) local += digits.slice(0, 2);
      if (digits.length > 2) local += ' ' + digits.slice(2, 5);
      if (digits.length > 5) local += ' ' + digits.slice(5, 7);
      if (digits.length > 7) local += ' ' + digits.slice(7, 9);
      input.value = local;
      return;
    }

    if (digits.indexOf('375') === 0) digits = digits.slice(3);
    digits = digits.slice(0, 9);
    if (!digits.length) {
      input.value = '';
      return;
    }
    var out = '+375';
    out += ' (' + digits.slice(0, 2);
    if (digits.length >= 2) out += ')';
    if (digits.length > 2) out += ' ' + digits.slice(2, 5);
    if (digits.length > 5) out += '-' + digits.slice(5, 7);
    if (digits.length > 7) out += '-' + digits.slice(7, 9);
    input.value = out;
  }

  function validateField(input) {
    var field = input.closest('.w-field');
    var valid = true;
    if (input.type === 'tel') {
      var digits = phoneDigits(input.value);
      if (input.closest('.w-field--phone')) {
        valid = digits.length >= 9;
      } else {
        valid = digits.replace(/^375/, '').length >= 9;
      }
    } else {
      valid = input.value.trim().length >= 2;
    }
    if (field) field.classList.toggle('is-error', !valid);
    return valid;
  }

  document.querySelectorAll('input[type="tel"]').forEach(function (input) {
    input.addEventListener('input', function () {
      maskPhone(input);
      var field = input.closest('.w-field');
      if (field && field.classList.contains('is-error')) validateField(input);
    });
    input.addEventListener('blur', function () {
      if (input.value) maskPhone(input);
    });
  });

  document.querySelectorAll('[data-form]').forEach(function (form) {
    form.querySelectorAll('input').forEach(function (input) {
      input.addEventListener('input', function () {
        var field = input.closest('.w-field');
        if (field && field.classList.contains('is-error') && input.value.trim()) {
          validateField(input);
        }
      });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var valid = true;
      form.querySelectorAll('input[required]').forEach(function (input) {
        if (!validateField(input)) valid = false;
      });
      if (!valid) {
        var firstError = form.querySelector('.w-field.is-error input');
        if (firstError) firstError.focus();
        return;
      }

      var btn = form.querySelector('button[type="submit"]');
      var original = btn ? btn.innerHTML : '';
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Заявка отправлена';
      }
      form.reset();
      form.querySelectorAll('.w-field').forEach(function (field) {
        field.classList.remove('is-error');
      });
      window.setTimeout(function () {
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = original;
        }
      }, 3000);
    });
  });
})();

/* Winter snow: white falling flakes, no snow plow */
(function () {
  if (!document.documentElement.classList.contains('winter') || !window.Snow) return;
  new Snow({ iconColor: '#fff', showSnowBalls: false });
})();
