{{--
    Pratinjau gambar pilihan + tombol Hapus, tanpa jQuery.
    Satu blok script melayani semua kotak unggah gambar di halaman
    (dipilih pakai data-gambar-unggah, jadi tidak usah ditulis ulang per halaman).
--}}
<script>
    (function () {
        var boxes = document.querySelectorAll('[data-gambar-unggah]');
        Array.prototype.forEach.call(boxes, function (box) {
            var input = box.querySelector('[data-gambar-input]');
            var prev = box.querySelector('[data-gambar-prev]');
            var img = box.querySelector('[data-gambar-thumb]');
            var hapus = box.querySelector('[data-gambar-hapus]');
            var lama = box.querySelector('[data-gambar-lama]');
            if (!input || !prev || !img || !hapus) { return; }

            var url = null;

            function bersihkan() {
                if (url) { URL.revokeObjectURL(url); url = null; }
                img.removeAttribute('src');
                prev.hidden = true;
                if (lama) { lama.hidden = false; }
            }

            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file || file.type.indexOf('image/') !== 0) { bersihkan(); return; }
                if (url) { URL.revokeObjectURL(url); }
                url = URL.createObjectURL(file);
                img.src = url;
                prev.hidden = false;
                if (lama) { lama.hidden = true; }
            });

            hapus.addEventListener('click', function () {
                input.value = '';
                bersihkan();
            });
        });
    })();
</script>
