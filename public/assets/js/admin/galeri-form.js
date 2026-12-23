/*
 * Pengalih field unggah Gambar vs URL Video pada halaman detail album Galeri.
 */
(function () {
    'use strict';

    function toggleTipeFile() {
        var tipeVideo = document.getElementById('tipe-2');
        var fileField = document.getElementById('file-field');
        var urlField = document.getElementById('url-field');
        var fileInput = document.getElementById('file');
        var urlInput = document.getElementById('file_url');
        if (!tipeVideo || !fileField || !urlField) return;

        var isVideo = !!tipeVideo.checked;
        fileField.style.display = isVideo ? 'none' : '';
        urlField.classList.toggle('d-none', !isVideo);
        urlField.style.display = isVideo ? '' : 'none';
        if (fileInput) fileInput.required = !isVideo;
        if (urlInput) urlInput.required = isVideo;
    }

    window.toggleTipeFile = toggleTipeFile;

    var radios = document.querySelectorAll('input[name="tipe"]');
    Array.prototype.forEach.call(radios, function (r) {
        r.addEventListener('change', toggleTipeFile);
    });

    toggleTipeFile();
})();
