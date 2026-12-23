/*
 * Pengalih field berdasarkan pilihan tipe tautan pada form Slider (create & edit).
 */
(function () {
    'use strict';

    var radio = document.querySelectorAll('.pilih-tipe');
    var grup = document.querySelectorAll('[data-saat]');
    if (!radio.length) return;

    function terapkan() {
        var tipe = '0';
        Array.prototype.forEach.call(radio, function (r) {
            if (r.checked) {
                tipe = r.value;
            }
        });
        Array.prototype.forEach.call(grup, function (g) {
            g.style.display = (g.getAttribute('data-saat') === tipe) ? '' : 'none';
        });
    }

    Array.prototype.forEach.call(radio, function (r) {
        r.addEventListener('change', terapkan);
    });

    terapkan();
})();
