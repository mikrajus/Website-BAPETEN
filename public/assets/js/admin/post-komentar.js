/*
 * Perilaku bersama halaman komentar: buka/sembunyikan isi komentar panjang.
 */
(function () {
    'use strict';

    if (window.__adminPostKomentarInit) return;
    window.__adminPostKomentarInit = true;

    Array.prototype.forEach.call(document.querySelectorAll('.buka-isi'), function (btn) {
        if (!btn.hasAttribute('data-asli')) {
            btn.setAttribute('data-asli', btn.innerHTML);
        }
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.buka-isi');
        if (!btn) {
            return;
        }
        if (!btn.hasAttribute('data-asli')) {
            btn.setAttribute('data-asli', btn.innerHTML);
        }
        var td = btn.parentNode;
        var penuh = td.querySelector('.isi-potong');
        var ringkas = td.querySelector('.isi-ringkas');
        if (!penuh) return;

        var buka = penuh.style.display !== 'block';
        penuh.style.display = buka ? 'block' : 'none';
        if (ringkas) {
            ringkas.style.display = buka ? 'none' : '';
        }
        btn.innerHTML = buka
            ? '<i class="fa fa-angle-double-up"></i> Sembunyikan'
            : btn.getAttribute('data-asli');
    });
})();
