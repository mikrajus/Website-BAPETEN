/*
 * Pemilih warna (swatch popover) pada form Main Menu.
 */
(function () {
    'use strict';

    var teks = document.getElementById('color');
    var tombol = document.getElementById('warna_konci');
    var popover = document.getElementById('warna_popover');
    var sampel = document.getElementById('warna_sampel');
    if (!teks || !tombol || !popover || !sampel) { return; }

    var hex = /^#[0-9a-fA-F]{6}$/;
    var swatches = popover.querySelectorAll('.swatch');

    function tandai() {
        var v = (teks.value || '').trim().toLowerCase();
        sampel.style.background = hex.test(v) ? v : '#ffffff';
        Array.prototype.forEach.call(swatches, function (s) {
            s.classList.toggle('aktif', s.getAttribute('data-warna').toLowerCase() === v);
        });
    }

    function buka(b) {
        popover.hidden = !b;
        tombol.setAttribute('aria-expanded', b ? 'true' : 'false');
    }

    tombol.addEventListener('click', function (e) {
        e.stopPropagation();
        buka(popover.hidden);
    });

    Array.prototype.forEach.call(swatches, function (s) {
        s.addEventListener('click', function (e) {
            e.stopPropagation();
            teks.value = s.getAttribute('data-warna');
            tandai();
            buka(false);
        });
    });

    teks.addEventListener('input', tandai);

    document.addEventListener('click', function (e) {
        if (!popover.hidden && !popover.contains(e.target) && !tombol.contains(e.target)) {
            buka(false);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            buka(false);
        }
    });

    tandai();
})();
