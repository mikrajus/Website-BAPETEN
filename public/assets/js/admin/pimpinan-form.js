/*
 * Form Pimpinan:
 * 1. Memfilter pilihan dropdown Unit Kerja sesuai radio Bahasa (1=Indonesia, 2=Inggris)
 * 2. Menyelaraskan Kategori ID & Urutan otomatis dari Unit Kerja yang dipilih
 * 3. Menampilkan pratinjau read-only "Tugas" yang ditarik langsung dari field unit_kerja.tugas
 */
(function () {
    'use strict';

    var selectUnit = document.getElementById('unit_kerja_id');
    var inputKategori = document.getElementById('kategori_id');
    var inputUrutan = document.getElementById('urutan');
    var tugasPreview = document.getElementById('pimpinan-tugas-preview');
    var editUnitLink = document.getElementById('pimpinan-edit-unit-link');
    var langRadios = document.querySelectorAll('input[name="filter_bahasa_unit"]');

    if (!selectUnit) return;

    var allOptions = Array.prototype.slice.call(selectUnit.querySelectorAll('option[data-bahasa-id]'));

    function getSelectedLang() {
        var checked = document.querySelector('input[name="filter_bahasa_unit"]:checked');
        return checked ? String(checked.value) : '';
    }

    function syncUnitDetails(changedByUser) {
        var opt = selectUnit.options[selectUnit.selectedIndex];
        if (!opt || !opt.value) {
            if (tugasPreview) {
                tugasPreview.textContent = 'Pilih Unit Kerja terlebih dahulu untuk menarik tugas unit kerja secara otomatis.';
            }
            if (editUnitLink) {
                editUnitLink.hidden = true;
            }
            return;
        }

        var katId = opt.getAttribute('data-kategori-id') || '';
        var urutanUnit = opt.getAttribute('data-urutan') || '';
        var tugasText = opt.getAttribute('data-tugas') || '';
        var editUrl = opt.getAttribute('data-edit-url') || '';

        if (inputKategori && (changedByUser || !inputKategori.value)) {
            inputKategori.value = katId;
        }
        if (inputUrutan && changedByUser && urutanUnit !== '') {
            inputUrutan.value = urutanUnit;
        }
        if (tugasPreview) {
            tugasPreview.textContent = tugasText !== ''
                ? tugasText
                : '(Unit kerja ini belum memiliki teks tugas. Anda dapat mengisinya di menu Pengaturan -> Unit Kerja.)';
        }
        if (editUnitLink) {
            if (editUrl) {
                editUnitLink.href = editUrl;
                editUnitLink.hidden = false;
            } else {
                editUnitLink.hidden = true;
            }
        }
    }

    function filterOptionsByLanguage(keepSelection) {
        var lang = getSelectedLang();
        var currentVal = selectUnit.value;
        var currentValid = false;

        allOptions.forEach(function (opt) {
            var match = !lang || opt.getAttribute('data-bahasa-id') === lang;
            opt.hidden = !match;
            opt.disabled = !match;
            if (match && opt.value === currentVal) {
                currentValid = true;
            }
        });

        if (!keepSelection || !currentValid) {
            // Jika sebelumnya punya pilihan unit, coba cari pasangan kategori_id yang sama di bahasa baru
            var prevOpt = allOptions.find(function (o) { return o.value === currentVal; });
            var prevKat = prevOpt ? prevOpt.getAttribute('data-kategori-id') : '';
            var pairedOpt = prevKat
                ? allOptions.find(function (o) {
                    return !o.disabled && o.getAttribute('data-kategori-id') === prevKat;
                })
                : null;

            selectUnit.value = pairedOpt ? pairedOpt.value : '';
            syncUnitDetails(true);
        } else {
            syncUnitDetails(false);
        }
    }

    Array.prototype.forEach.call(langRadios, function (radio) {
        radio.addEventListener('change', function () {
            filterOptionsByLanguage(false);
        });
    });

    selectUnit.addEventListener('change', function () {
        syncUnitDetails(true);
    });

    filterOptionsByLanguage(true);
})();
