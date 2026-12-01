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

        // Multi-upload gambar (hingga batas data-max, mendukung tambah bertahap & hapus per item)
        var multiBoxes = document.querySelectorAll('[data-gambar-multi-unggah]');
        Array.prototype.forEach.call(multiBoxes, function (box) {
            var input = box.querySelector('[data-gambar-multi-input]');
            var grid = box.querySelector('[data-gambar-multi-grid]');
            var counter = box.querySelector('[data-gambar-multi-counter]');
            var warn = box.querySelector('[data-gambar-multi-warn]');
            var max = parseInt(box.getAttribute('data-max') || '6', 10) || 6;
            if (!input || !grid) { return; }

            var selectedFiles = [];
            var objectUrls = [];

            function countExisting() {
                return grid.querySelectorAll('[data-gambar-multi-lama]').length;
            }

            function syncInputFiles() {
                if (typeof DataTransfer === 'undefined') { return; }
                var dt = new DataTransfer();
                selectedFiles.forEach(function (file) { dt.items.add(file); });
                input.files = dt.files;
            }

            function showWarn(msg) {
                if (!warn) { return; }
                if (!msg) { warn.hidden = true; warn.textContent = ''; return; }
                warn.textContent = msg;
                warn.hidden = false;
            }

            function updateCounter() {
                var total = countExisting() + selectedFiles.length;
                if (counter) {
                    counter.textContent = total + ' / ' + max + ' gambar';
                }
                input.disabled = total >= max;
            }

            function renderNewPreviews() {
                objectUrls.forEach(function (u) { URL.revokeObjectURL(u); });
                objectUrls = [];
                Array.prototype.forEach.call(grid.querySelectorAll('[data-gambar-multi-baru]'), function (node) {
                    node.remove();
                });

                selectedFiles.forEach(function (file, idx) {
                    var blobUrl = URL.createObjectURL(file);
                    objectUrls.push(blobUrl);

                    var item = document.createElement('div');
                    item.className = 'gambar-multi-item';
                    item.setAttribute('data-gambar-multi-baru', '1');

                    var img = document.createElement('img');
                    img.src = blobUrl;
                    img.alt = file.name;

                    var badge = document.createElement('span');
                    badge.className = 'gambar-multi-badge';
                    badge.textContent = 'Baru';

                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'gambar-multi-remove';
                    btn.title = 'Batalkan gambar ini';
                    btn.innerHTML = '<i class="fa fa-times"></i>';
                    btn.addEventListener('click', function () {
                        selectedFiles.splice(idx, 1);
                        syncInputFiles();
                        showWarn('');
                        renderNewPreviews();
                    });

                    item.appendChild(img);
                    item.appendChild(badge);
                    item.appendChild(btn);
                    grid.appendChild(item);
                });

                updateCounter();
            }

            grid.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-gambar-multi-remove-lama]');
                if (!btn) { return; }
                var card = btn.closest('[data-gambar-multi-lama]');
                if (card) { card.remove(); }
                showWarn('');
                updateCounter();
            });

            input.addEventListener('change', function () {
                var incoming = Array.prototype.slice.call(input.files || []);
                if (!incoming.length) { return; }

                var remaining = Math.max(0, max - countExisting() - selectedFiles.length);
                var skipped = 0;

                incoming.forEach(function (file) {
                    if (file.type.indexOf('image/') !== 0) { return; }
                    if (remaining <= 0) { skipped += 1; return; }
                    selectedFiles.push(file);
                    remaining -= 1;
                });

                syncInputFiles();
                showWarn(skipped > 0 ? 'Batas maksimal ' + max + ' gambar tercapai. ' + skipped + ' gambar tambahan dilewati.' : '');
                renderNewPreviews();
            });

            var form = box.closest('form');
            if (form) {
                form.addEventListener('reset', function () {
                    setTimeout(function () {
                        selectedFiles = [];
                        syncInputFiles();
                        showWarn('');
                        renderNewPreviews();
                    }, 0);
                });
            }

            updateCounter();
        });
    })();
</script>
