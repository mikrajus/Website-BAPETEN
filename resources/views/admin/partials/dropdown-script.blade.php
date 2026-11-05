{{--
    Dropdown aksi "Lainnya" di kolom tabel, tanpa jQuery.
    Menu diposisikan pakai fixed biar tidak terpotong kotak tabel yang overflow,
    dan otomatis buka ke atas kalau ruang di bawah tidak cukup.
--}}
<script>
    (function () {
        function tutupSemua() {
            Array.prototype.forEach.call(document.querySelectorAll('.dropdown.open'), function (d) {
                d.classList.remove('open');
                var m = d.querySelector('.dropdown-menu');
                if (m) {
                    m.style.position = '';
                    m.style.top = '';
                    m.style.left = '';
                    m.style.right = '';
                }
            });
        }

        function buka(btn, grup, menu) {
            grup.classList.add('open');
            menu.style.position = 'fixed';
            menu.style.top = '0px';
            menu.style.left = '0px';
            menu.style.right = 'auto';

            var r = btn.getBoundingClientRect();
            var mw = menu.offsetWidth;
            var mh = menu.offsetHeight;

            var top = r.bottom + 2;
            if (top + mh > window.innerHeight - 8) {
                top = r.top - mh - 2;
                if (top < 8) {
                    top = Math.max(8, window.innerHeight - mh - 8);
                }
            }

            var left = r.right - mw;
            if (left < 8) {
                left = 8;
            }

            menu.style.top = top + 'px';
            menu.style.left = left + 'px';
        }

        Array.prototype.forEach.call(document.querySelectorAll('[data-dropdown]'), function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                var grup = btn.parentNode;
                var menu = grup.querySelector('.dropdown-menu');
                if (!menu) {
                    return;
                }

                var sudahBuka = grup.classList.contains('open');
                tutupSemua();
                if (!sudahBuka) {
                    buka(btn, grup, menu);
                }
            });
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.dropdown')) {
                tutupSemua();
            }
        });

        window.addEventListener('resize', tutupSemua);
        window.addEventListener('scroll', tutupSemua, true);
    })();
</script>
