$(function () {
  const $form = $('#registrationForm');

  function showError($field, message) {
    $field.closest('.field').addClass('invalid').find('.error').text(message);
  }
  function clearError($field) {
    $field.closest('.field').removeClass('invalid').find('.error').text('');
  }

  $form.find('input, select, textarea').on('input change', function () {
    clearError($(this));
    if (this.id === 'agree') $('.consent-error').text('');
  });

  $form.on('submit', function (event) {
    let valid = true;
    const required = ['#full_name', '#email', '#phone', '#dob', '#course', '#address'];

    required.forEach(function (selector) {
      const $field = $(selector);
      if (!$field.val().trim()) {
        showError($field, 'This field is required.');
        valid = false;
      }
    });

    const $email = $('#email');
    if ($email.val().trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($email.val().trim())) {
      showError($email, 'Please enter a valid email address.');
      valid = false;
    }

    const $phone = $('#phone');
    if ($phone.val().trim() && !/^[0-9+\-\s()]{7,15}$/.test($phone.val().trim())) {
      showError($phone, 'Please enter a valid phone number.');
      valid = false;
    }

    if (!$('#agree').is(':checked')) {
      $('.consent-error').text('Please confirm the information is accurate.');
      valid = false;
    }

    if (!valid) {
      event.preventDefault();
      const $firstError = $('.field.invalid').first();
      if ($firstError.length) $('html, body').animate({ scrollTop: $firstError.offset().top - 100 }, 250);
    }
  });
});
