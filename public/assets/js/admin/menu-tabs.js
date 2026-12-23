/*
 * Navigasi kartu-tab (Frontend, Backend, RSS) & tombol lipat kotak pada halaman Menu.
 */
(function () {
    'use strict';

    var kartu = document.querySelectorAll('.kartu-tab');
    var kotak = document.querySelectorAll('.kotak-menu');

    function tampilkan(id, elKartu) {
        Array.prototype.forEach.call(kotak, function (k) {
            k.style.display = (k.id === id) ? '' : 'none';
        });
        Array.prototype.forEach.call(kartu, function (k) {
            k.classList.toggle('pilih', k === elKartu);
        });
        var target = document.getElementById(id);
        if (target) {
            window.scrollTo({
                top: target.getBoundingClientRect().top + window.pageYOffset - 70,
                behavior: 'smooth'
            });
        }
    }

    Array.prototype.forEach.call(kartu, function (k) {
        k.addEventListener('click', function (e) {
            e.preventDefault();
            tampilkan(this.getAttribute('data-target'), this);
        });
    });

    var lipat = document.querySelectorAll('[data-lipat]');
    Array.prototype.forEach.call(lipat, function (btn) {
        var box = btn.closest('.kotak-menu');
        if (!box) return;
        btn.addEventListener('click', function () {
            var daftar = box.querySelectorAll('.isi-kotak');
            var terlipat = box.classList.contains('terlipat');
            Array.prototype.forEach.call(daftar, function (el) {
                el.style.display = terlipat ? '' : 'none';
            });
            box.classList.toggle('terlipat');
            var ic = btn.querySelector('i');
            if (ic) {
                ic.className = terlipat ? 'fa fa-minus' : 'fa fa-plus';
            }
        });
    });
})();
