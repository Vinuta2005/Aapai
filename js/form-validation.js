(function () {
  function hasRepeatingChars(str) {
    return /(.)\1{2,}/.test(str);
  }

  function isStrongPassword(p) {
    if (p.length < 6) return false;
    if (!/[A-Z]/.test(p)) return false;
    if (!/[a-z]/.test(p)) return false;
    if (!/[0-9]/.test(p)) return false;
    if (!/[^A-Za-z0-9]/.test(p)) return false;
    if (hasRepeatingChars(p)) return false;
    return true;
  }

  function validateName(input) {
    var v = (input.value || '').trim();
    if (v.length < 2) return 'Name must be at least 2 characters.';
    if (/[0-9]/.test(v)) return 'Name cannot contain numbers.';
    if (!/^[a-zA-Z\s.'-]+$/.test(v)) return 'Name can only contain letters and spaces.';
    return '';
  }

  function validateEmail(input) {
    var v = (input.value || '').trim();
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter a valid email with @ and domain.';
    return '';
  }

  function validatePhone(input) {
    var v = (input.value || '').replace(/\s/g, '');
    if (!/^[0-9]{10}$/.test(v)) return 'Phone must be 10 digits.';
    return '';
  }

  function showFieldError(input, msg) {
    input.setCustomValidity(msg || '');
    var hint = input.parentElement && input.parentElement.parentElement
      ? input.parentElement.parentElement.querySelector('.field-error')
      : null;
    if (!hint && input.parentElement) {
      hint = input.parentElement.querySelector('.field-error');
    }
    if (hint) hint.textContent = msg || '';
  }

  window.AapaiValidation = {
    attachRegistrationForm: function (form) {
      if (!form) return;
      var name = form.querySelector('[name="name"]');
      var email = form.querySelector('[name="email"]');
      var phone = form.querySelector('[name="phone"]');
      var pass = form.querySelector('[name="password"]');
      var confirm = form.querySelector('[name="confirm_password"]');

      form.addEventListener('submit', function (e) {
        var ok = true;
        if (name) {
          var nm = validateName(name);
          showFieldError(name, nm);
          if (nm) ok = false;
        }
        if (email) {
          var em = validateEmail(email);
          showFieldError(email, em);
          if (em) ok = false;
        }
        if (phone) {
          var ph = validatePhone(phone);
          showFieldError(phone, ph);
          if (ph) ok = false;
        }
        if (pass) {
          var pv = pass.value || '';
          var msg = '';
          if (!isStrongPassword(pv)) {
            msg = 'Use 6+ chars with upper, lower, number, special char, no triple repeats.';
          }
          if (confirm && pv !== confirm.value) {
            msg = 'Passwords do not match.';
          }
          showFieldError(pass, msg);
          if (confirm) showFieldError(confirm, msg);
          if (msg) ok = false;
        }
        if (!ok) e.preventDefault();
      });

      [name, email, phone, pass, confirm].forEach(function (el) {
        if (!el) return;
        el.addEventListener('input', function () {
          showFieldError(el, '');
        });
      });
    }
  };
})();
