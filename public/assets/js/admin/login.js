(function () {
    'use strict';

    var toggleBtn = document.getElementById('password-toggle');
    var passwordField = document.getElementById('password-field');

    if (toggleBtn && passwordField) {
        toggleBtn.addEventListener('click', function () {
            var isPassword = passwordField.getAttribute('type') === 'password';
            passwordField.setAttribute('type', isPassword ? 'text' : 'password');
            var icon = this.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            }
        });
    }

    var captchaImg = document.getElementById('captcha-img');
    var refreshBtn = document.getElementById('refresh-captcha');
    var previewBox = document.getElementById('captcha-preview');
    var captchaInput = document.getElementById('captcha-field');
    var baseUrl = (captchaImg && captchaImg.getAttribute('data-captcha-url'))
        || (captchaImg ? captchaImg.src.split('?')[0] : '');

    function reloadCaptcha() {
        if (!captchaImg || !baseUrl) return;
        captchaImg.src = baseUrl + '?t=' + Date.now();
        if (captchaInput) {
            captchaInput.value = '';
            captchaInput.focus();
        }
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', reloadCaptcha);
    }
    if (previewBox) {
        previewBox.addEventListener('click', reloadCaptcha);
    }
})();
