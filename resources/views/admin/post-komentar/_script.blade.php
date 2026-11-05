{{-- Perilaku bersama halaman komentar: buka isi komentar panjang.
Memakai vanilla JS karena layout admin tidak memuat jQuery. --}}
<script>
    (function () {
        'use strict';

        /* ── Isi komentar panjang ────────────────────────────────────────── */
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.buka-isi');
            if (!btn) {
                return;
            }
            var td = btn.parentNode;
            var penuh = td.querySelector('.isi-potong');
            var ringkas = td.querySelector('.isi-ringkas');
            var buka = penuh.style.display !== 'block';
            penuh.style.display = buka ? 'block' : 'none';
            if (ringkas) {
                ringkas.style.display = buka ? 'none' : '';
            }
            btn.innerHTML = buka
                ? '<i class="fa fa-angle-double-up"></i> Sembunyikan'
                : btn.getAttribute('data-asli');
        });

        // Simpan teks tombol sebelum diubah supaya bisa dikembalikan.
        Array.prototype.forEach.call(document.querySelectorAll('.buka-isi'), function (btn) {
            btn.setAttribute('data-asli', btn.innerHTML);
        });
    })();
</script>
