/*
 * Admin Rich Text Editor
 * Menangani contenteditable toolbar, tautan, gambar, video, berkas, tabel, dan sinkronisasi textarea.
 */
(function () {
    'use strict';

    document.execCommand('defaultParagraphSeparator', false, 'p');
    document.execCommand('styleWithCSS', false, true);

    var scriptEl = document.currentScript || document.querySelector('script[data-media-upload-url]');
    var URL_UNGAH = (scriptEl && scriptEl.getAttribute('data-media-upload-url')) || window.ADMIN_MEDIA_UPLOAD_URL || '';
    var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    function bersihkanGayaTataLetak(root) {
        if (!root || !root.querySelectorAll) {
            return;
        }
        var propertiTerlarang = [
            'float', 'position', 'top', 'right', 'bottom', 'left', 'z-index',
            'width', 'min-width', 'max-width', 'height', 'min-height', 'max-height',
            'margin', 'margin-left', 'margin-right', 'padding-left', 'padding-right'
        ];
        Array.prototype.forEach.call(root.querySelectorAll('[style]'), function (el) {
            var tag = (el.tagName || '').toUpperCase();
            if (tag === 'IMG' || tag === 'TABLE' || tag === 'IFRAME') {
                el.style.removeProperty('float');
                el.style.removeProperty('position');
                return;
            }
            propertiTerlarang.forEach(function (prop) {
                el.style.removeProperty(prop);
            });
            if (!el.getAttribute('style') || !el.getAttribute('style').trim()) {
                el.removeAttribute('style');
            }
        });
    }

    function bersihkanHtml(area) {
        bersihkanGayaTataLetak(area);
        var html = area.innerHTML;
        var norma = html.replace(/^\s+/, '').replace(/\s+$/, '');
        if (norma === '' || norma === '<br>' || norma === '<p><br></p>' || norma === '<div><br></div>') {
            return '';
        }
        return html;
    }

    function pasangEditor(wadah) {
        var area = wadah.querySelector('[data-editor-area]');
        var teks = wadah.querySelector('textarea.editor-sync');
        if (!area || !teks) {
            return;
        }

        function sinkron() {
            teks.value = bersihkanHtml(area);
        }

        area.addEventListener('input', sinkron);
        area.addEventListener('blur', sinkron);
        area.addEventListener('paste', function () {
            window.setTimeout(sinkron, 0);
        });

        if (teks.value.trim() !== '') {
            area.innerHTML = teks.value;
            sinkron();
        }

        var seleksi = null;
        var selFormat = wadah.querySelector('select[data-ed-cmd="formatBlock"]');
        var selFont = wadah.querySelector('select[data-ed-cmd="fontName"]');
        var selUkuran = wadah.querySelector('select[data-ed-cmd="fontSize"]');
        var daftarTombolStatus = wadah.querySelectorAll(
            'button[data-ed-cmd="bold"], button[data-ed-cmd="italic"], button[data-ed-cmd="underline"], ' +
            'button[data-ed-cmd="strikeThrough"], button[data-ed-cmd="justifyLeft"], button[data-ed-cmd="justifyCenter"], ' +
            'button[data-ed-cmd="justifyRight"], button[data-ed-cmd="justifyFull"], ' +
            'button[data-ed-cmd="insertUnorderedList"], button[data-ed-cmd="insertOrderedList"]'
        );

        function deteksiFormatBlok(node) {
            var blokValid = { H1: 'H1', H2: 'H2', H3: 'H3', H4: 'H4', P: 'P', PRE: 'PRE', BLOCKQUOTE: 'BLOCKQUOTE' };
            var cur = node && node.nodeType === 3 ? node.parentNode : node;
            while (cur && cur !== area) {
                if (cur.nodeType === 1 && blokValid[cur.tagName]) {
                    return blokValid[cur.tagName];
                }
                cur = cur.parentNode;
            }
            try {
                var val = String(document.queryCommandValue('formatBlock') || '').replace(/[<>]/g, '').toUpperCase();
                if (blokValid[val]) {
                    return blokValid[val];
                }
            } catch (err) { }
            return '';
        }

        function deteksiFont(node) {
            if (!selFont) {
                return '';
            }
            var cur = node && node.nodeType === 3 ? node.parentNode : node;
            var kandidat = '';
            while (cur && cur !== area) {
                if (cur.nodeType === 1) {
                    if (cur.tagName === 'FONT' && cur.getAttribute('face')) {
                        kandidat = cur.getAttribute('face');
                        break;
                    }
                    if (cur.style && cur.style.fontFamily) {
                        kandidat = cur.style.fontFamily;
                        break;
                    }
                }
                cur = cur.parentNode;
            }
            if (!kandidat) {
                try {
                    kandidat = String(document.queryCommandValue('fontName') || '');
                } catch (err) { }
            }
            var bersih = kandidat.replace(/["']/g, '').split(',')[0].trim().toLowerCase();
            var opsi = selFont.options;
            for (var i = 0; i < opsi.length; i++) {
                if (opsi[i].value && opsi[i].value.toLowerCase() === bersih) {
                    return opsi[i].value;
                }
            }
            return '';
        }

        function deteksiUkuran(node) {
            if (!selUkuran) {
                return '';
            }
            var cur = node && node.nodeType === 3 ? node.parentNode : node;
            while (cur && cur !== area) {
                if (cur.nodeType === 1) {
                    if (cur.tagName === 'FONT' && cur.getAttribute('size')) {
                        return String(cur.getAttribute('size'));
                    }
                    if (cur.style && cur.style.fontSize) {
                        var fs = cur.style.fontSize.toLowerCase();
                        if (fs === 'small' || fs === '13px' || fs === '12px') { return '2'; }
                        if (fs === 'medium' || fs === '15px' || fs === '16px') { return '3'; }
                        if (fs === 'large' || fs === '18px') { return '4'; }
                        if (fs === 'x-large' || fs === '24px') { return '5'; }
                    }
                }
                cur = cur.parentNode;
            }
            try {
                var qSize = String(document.queryCommandValue('fontSize') || '');
                if (['2', '3', '4', '5'].indexOf(qSize) !== -1) {
                    return qSize;
                }
            } catch (err) { }
            return '';
        }

        function perbaruiStatusToolbar() {
            var sel = window.getSelection ? window.getSelection() : null;
            var node = null;
            if (sel && sel.rangeCount && area.contains(sel.anchorNode)) {
                node = sel.anchorNode;
            } else if (seleksi && area.contains(seleksi.startContainer)) {
                node = seleksi.startContainer;
            }

            if (!node) {
                return;
            }

            if (selFormat) {
                var fmt = deteksiFormatBlok(node);
                selFormat.value = fmt;
                selFormat.classList.toggle('aktif', fmt !== '');
            }

            if (selFont) {
                var fnt = deteksiFont(node);
                selFont.value = fnt;
                selFont.classList.toggle('aktif', fnt !== '');
            }

            if (selUkuran) {
                var ukr = deteksiUkuran(node);
                selUkuran.value = ukr;
                selUkuran.classList.toggle('aktif', ukr !== '');
            }

            Array.prototype.forEach.call(daftarTombolStatus, function (btn) {
                var cmd = btn.getAttribute('data-ed-cmd');
                var aktif = false;
                try {
                    aktif = !!document.queryCommandState(cmd);
                } catch (err) { }
                btn.classList.toggle('aktif', aktif);
            });
        }

        function simpanSeleksi() {
            var sel = window.getSelection ? window.getSelection() : null;
            if (sel && sel.rangeCount && area.contains(sel.anchorNode)) {
                seleksi = sel.getRangeAt(0).cloneRange();
                perbaruiStatusToolbar();
            }
        }

        Array.prototype.forEach.call(['keyup', 'mouseup', 'input', 'click', 'focus'], function (ev) {
            area.addEventListener(ev, simpanSeleksi);
        });

        document.addEventListener('selectionchange', function () {
            var sel = window.getSelection ? window.getSelection() : null;
            if (sel && sel.rangeCount && area.contains(sel.anchorNode)) {
                seleksi = sel.getRangeAt(0).cloneRange();
                perbaruiStatusToolbar();
            }
        });

        function pulihkanSeleksi() {
            area.focus();
            if (seleksi) {
                var sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(seleksi);
            }
        }

        function teksTerpilih() {
            if (seleksi && !seleksi.collapsed) {
                return seleksi.toString();
            }
            return '';
        }

        function escHtml(t) {
            return String(t).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function escAttr(t) {
            return String(t).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function tutupPop() {
            Array.prototype.forEach.call(wadah.querySelectorAll('.ed-pop-wrap.open'), function (el) {
                el.classList.remove('open');
            });
        }

        function terapkanLink() {
            var panel = wadah.querySelector('[data-ed-pop-panel="link"]');
            if (!panel) {
                return;
            }
            var inputUrl = panel.querySelector('[data-link-url]');
            var inputTeks = panel.querySelector('[data-link-text]');
            var kotakBlank = panel.querySelector('[data-link-blank]');
            var url = (inputUrl.value || '').trim();
            var label = (inputTeks.value || '').trim();

            if (url === '') {
                inputUrl.focus();
                return;
            }

            pulihkanSeleksi();
            var target = kotakBlank.checked ? ' target="_blank" rel="noopener"' : '';
            var isi = label !== '' ? escHtml(label) : escHtml(url);
            document.execCommand('insertHTML', false,
                '<a href="' + escAttr(url) + '"' + target + '>' + isi + '</a>');

            sinkron();
            tutupPop();
        }

        function cariKeAtas(node, tag) {
            while (node && node !== area) {
                if (node.nodeType === 1 && node.tagName === tag) {
                    return node;
                }
                node = node.parentNode;
            }
            return null;
        }

        function aksiTabel(aksi) {
            if (aksi === 'insert') {
                var panelTabel = wadah.querySelector('[data-ed-pop-panel="table"]');
                var inputBaris = panelTabel ? panelTabel.querySelector('[data-tabel-baris]') : null;
                var inputKolom = panelTabel ? panelTabel.querySelector('[data-tabel-kolom]') : null;
                var baris = inputBaris ? parseInt(inputBaris.value, 10) : 3;
                var kolom = inputKolom ? parseInt(inputKolom.value, 10) : 3;
                baris = baris > 0 ? Math.min(baris, 50) : 3;
                kolom = kolom > 0 ? Math.min(kolom, 50) : 3;
                var tb = '<table border="1" cellpadding="4" cellspacing="0" style="border-collapse: collapse; width: 100%;"><tbody>';
                for (var i = 0; i < baris; i++) {
                    tb += '<tr>';
                    for (var j = 0; j < kolom; j++) {
                        tb += '<td>&nbsp;</td>';
                    }
                    tb += '</tr>';
                }
                tb += '</tbody></table><p><br></p>';
                pulihkanSeleksi();
                document.execCommand('insertHTML', false, tb);
                sinkron();
                return;
            }

            pulihkanSeleksi();
            var sel = window.getSelection ? window.getSelection() : null;
            var jangkar = sel && sel.rangeCount ? sel.anchorNode : null;
            var selTabel = (jangkar && area.contains(jangkar)) ? (cariKeAtas(jangkar, 'TD') || cariKeAtas(jangkar, 'TH')) : null;

            if (!selTabel) {
                window.alert('Letakkan kursor di dalam tabel terlebih dahulu.');
                return;
            }

            var barisIni = cariKeAtas(selTabel, 'TR');
            var tabel = cariKeAtas(selTabel, 'TABLE');
            if (!barisIni || !tabel) {
                return;
            }
            var indeks = Array.prototype.indexOf.call(barisIni.children, selTabel);

            function barisBaru() {
                var tr = document.createElement('tr');
                var tag = barisIni.parentNode.tagName === 'THEAD' ? 'th' : 'td';
                for (var n = 0; n < barisIni.children.length; n++) {
                    tr.appendChild(document.createElement(tag));
                }
                return tr;
            }

            switch (aksi) {
                case 'row-above':
                    barisIni.parentNode.insertBefore(barisBaru(), barisIni);
                    break;
                case 'row-below':
                    barisIni.parentNode.insertBefore(barisBaru(), barisIni.nextSibling);
                    break;
                case 'col-left':
                case 'col-right':
                    Array.prototype.forEach.call(tabel.rows, function (tr) {
                        var acuan = tr.children[indeks] || null;
                        var td = document.createElement(tr.parentNode.tagName === 'THEAD' ? 'th' : 'td');
                        tr.insertBefore(td, acuan ? (aksi === 'col-left' ? acuan : acuan.nextSibling) : null);
                    });
                    break;
                case 'head-add':
                    if (!tabel.tHead) {
                        var thead = document.createElement('thead');
                        var barisKepala = document.createElement('tr');
                        var jumlahKolom = tabel.rows.length ? tabel.rows[0].children.length : indeks + 1;
                        for (var k = 0; k < jumlahKolom; k++) {
                            var th = document.createElement('th');
                            th.innerHTML = '&nbsp;';
                            barisKepala.appendChild(th);
                        }
                        thead.appendChild(barisKepala);
                        tabel.insertBefore(thead, tabel.firstChild);
                    }
                    break;
                case 'head-del':
                    if (tabel.tHead) {
                        tabel.tHead.parentNode.removeChild(tabel.tHead);
                    }
                    break;
                case 'col-del':
                    Array.prototype.forEach.call(tabel.rows, function (tr) {
                        if (tr.children[indeks]) {
                            tr.removeChild(tr.children[indeks]);
                        }
                    });
                    break;
                case 'row-del':
                    barisIni.parentNode.removeChild(barisIni);
                    break;
                case 'table-del':
                    tabel.parentNode.removeChild(tabel);
                    break;
            }
            sinkron();
        }

        function unggah(file, jenis, sukses, gagal) {
            var fd = new FormData();
            fd.append('file', file);
            fd.append('jenis', jenis);
            var xhr = new XMLHttpRequest();
            xhr.open('POST', URL_UNGAH, true);
            xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.onload = function () {
                var data = null;
                try {
                    data = JSON.parse(xhr.responseText);
                } catch (e) { }
                if (xhr.status >= 200 && xhr.status < 300 && data && data.url) {
                    sukses(data);
                } else {
                    gagal(data && data.message ? data.message : ('Gagal mengunggah (HTTP ' + xhr.status + ').'));
                }
            };
            xhr.onerror = function () {
                gagal('Koneksi gagal saat mengunggah.');
            };
            xhr.send(fd);
        }

        function sisipHtml(html) {
            pulihkanSeleksi();
            document.execCommand('insertHTML', false, html);
            sinkron();
            tutupPop();
        }

        function pilihGambarInline(imgEl, startCrop) {
            if (!imgEl || !window.AdminInlineImageEditor) {
                return;
            }
            window.AdminInlineImageEditor.select({
                area: area,
                img: imgEl,
                startCrop: !!startCrop,
                onUpload: function (fileToUpload, ok, fail) {
                    unggah(fileToUpload, 'gambar', function (d) { ok(d.url); }, fail);
                },
                onSync: sinkron
            });
        }

        function sisipGambarUrl(u, alt) {
            var token = 'edimg_' + Date.now() + '_' + Math.floor(Math.random() * 10000);
            var altAttr = alt ? ' alt="' + escAttr(alt) + '"' : '';
            sisipHtml('<img src="' + escAttr(u) + '"' + altAttr + ' data-ed-new="' + token + '" style="max-width: 100%; height: auto;">');
            var inserted = area.querySelector('img[data-ed-new="' + token + '"]');
            if (inserted) {
                inserted.removeAttribute('data-ed-new');
                sinkron();
                var activate = function () { pilihGambarInline(inserted, false); };
                if (inserted.complete && inserted.naturalWidth > 0) {
                    window.setTimeout(activate, 30);
                } else {
                    inserted.addEventListener('load', function onL() {
                        inserted.removeEventListener('load', onL);
                        activate();
                    });
                }
            }
        }

        function terapkanGambar() {
            var panel = wadah.querySelector('[data-ed-pop-panel="image"]');
            var file = panel.querySelector('[data-image-file]');
            var inputUrl = panel.querySelector('[data-image-url]');
            var inputAlt = panel.querySelector('[data-image-alt]');
            var status = panel.querySelector('[data-image-status]');
            var url = (inputUrl.value || '').trim();
            var alt = (inputAlt.value || '').trim();
            status.textContent = '';

            if (file.files && file.files[0]) {
                status.textContent = 'Mengunggah...';
                unggah(file.files[0], 'gambar', function (d) {
                    file.value = '';
                    inputUrl.value = '';
                    inputAlt.value = '';
                    sisipGambarUrl(d.url, alt);
                }, function (m) { status.textContent = m; });
                return;
            }
            if (url !== '') {
                inputUrl.value = '';
                inputAlt.value = '';
                sisipGambarUrl(url, alt);
                return;
            }
            status.textContent = 'Pilih gambar atau isi URL.';
        }

        // Klik gambar di dalam field konten untuk Resize/Align/Pan & Zoom Crop langsung di tempat;
        // Double-click langsung masuk mode Pan & Zoom Crop!
        area.addEventListener('click', function (e) {
            var img = e.target && e.target.tagName === 'IMG' ? e.target : null;
            if (img && area.contains(img)) {
                pilihGambarInline(img, false);
            }
        });
        area.addEventListener('dblclick', function (e) {
            var img = e.target && e.target.tagName === 'IMG' ? e.target : null;
            if (img && area.contains(img)) {
                e.preventDefault();
                pilihGambarInline(img, true);
            }
        });

        function jadikanVideo(isi) {
            var t = (isi || '').trim();
            if (t === '') {
                return null;
            }
            if (/<(iframe|video|embed)/i.test(t)) {
                return t;
            }
            var yt = t.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/|live\/))([A-Za-z0-9_-]{6,})/);
            if (yt) {
                return '<iframe width="560" height="315" src="https://www.youtube.com/embed/' + yt[1] + '" frameborder="0" allowfullscreen></iframe>';
            }
            var vm = t.match(/vimeo\.com\/(?:video\/)?(\d+)/);
            if (vm) {
                return '<iframe width="560" height="315" src="https://player.vimeo.com/video/' + vm[1] + '" frameborder="0" allowfullscreen></iframe>';
            }
            return null;
        }

        function terapkanVideo() {
            var panel = wadah.querySelector('[data-ed-pop-panel="video"]');
            var isi = panel.querySelector('[data-video-isi]');
            var status = panel.querySelector('[data-video-status]');
            status.textContent = '';
            var html = jadikanVideo(isi.value);
            if (html === null) {
                status.textContent = 'Tempel kode embed atau tautan YouTube/Vimeo yang valid.';
                return;
            }
            sisipHtml('<p>' + html + '</p>');
        }

        function terapkanFile() {
            var panel = wadah.querySelector('[data-ed-pop-panel="file"]');
            var file = panel.querySelector('[data-file-input]');
            var inputUrl = panel.querySelector('[data-file-url]');
            var inputTeks = panel.querySelector('[data-file-text]');
            var status = panel.querySelector('[data-file-status]');
            var url = (inputUrl.value || '').trim();
            var label = (inputTeks.value || '').trim();
            status.textContent = '';

            function tautan(u, nama) {
                var teks = label !== '' ? label : (nama || u);
                sisipHtml('<a href="' + escAttr(u) + '" target="_blank" rel="noopener">' + escHtml(teks) + '</a>');
            }

            if (file.files && file.files[0]) {
                var f = file.files[0];
                status.textContent = 'Mengunggah ' + f.name + '...';
                unggah(f, 'berkas', function (d) { tautan(d.url, f.name); }, function (m) { status.textContent = m; });
                return;
            }
            if (url !== '') {
                tautan(url, null);
                return;
            }
            status.textContent = 'Pilih berkas atau isi URL.';
        }

        function jalankan(cmd, val) {
            switch (cmd) {
                case 'fontSize':
                    document.execCommand('fontSize', false, val);
                    break;
                case 'formatBlock':
                    if (val) {
                        document.execCommand('formatBlock', false, val);
                    }
                    break;
                default:
                    document.execCommand(cmd, false, val === undefined ? null : val);
            }
            sinkron();
            simpanSeleksi();
            perbaruiStatusToolbar();
        }

        var sumber = null;

        function toggleSumber() {
            if (wadah.classList.contains('mode-sumber')) {
                teks.value = bersihkanHtml(area);
                if (sumber) {
                    area.innerHTML = sumber.value;
                }
                sinkron();
                area.style.display = '';
                if (sumber) {
                    sumber.style.display = 'none';
                }
                wadah.classList.remove('mode-sumber');
                area.focus();
                return;
            }

            if (!sumber) {
                sumber = document.createElement('textarea');
                sumber.className = 'editor-source';
                area.parentNode.insertBefore(sumber, area.nextSibling);
            }
            sumber.value = teks.value;
            area.style.display = 'none';
            sumber.style.display = 'block';
            wadah.classList.add('mode-sumber');
            sumber.focus();
        }

        wadah.addEventListener('click', function (e) {
            var pemicu = e.target.closest('[data-ed-pop]');
            if (pemicu) {
                var wrap = pemicu.closest('.ed-pop-wrap');
                var sudahTerbuka = wrap.classList.contains('open');
                tutupPop();
                if (!sudahTerbuka) {
                    wrap.classList.add('open');
                    var jenis = pemicu.getAttribute('data-ed-pop');
                    if (jenis === 'link') {
                        var panel = wadah.querySelector('[data-ed-pop-panel="link"]');
                        if (panel) {
                            var inputUrl = panel.querySelector('[data-link-url]');
                            var inputTeks = panel.querySelector('[data-link-text]');
                            inputTeks.value = teksTerpilih();
                            inputUrl.value = '';
                            panel.querySelector('[data-link-blank]').checked = false;
                            window.setTimeout(function () {
                                (inputTeks.value ? inputUrl : inputTeks).focus();
                            }, 0);
                        }
                    } else if (jenis === 'image' || jenis === 'video' || jenis === 'file') {
                        var panelMedia = wadah.querySelector('[data-ed-pop-panel="' + jenis + '"]');
                        var statusMedia = panelMedia ? panelMedia.querySelector('.ed-pop-status') : null;
                        if (statusMedia) {
                            statusMedia.textContent = '';
                        }
                    }
                }
                return;
            }

            if (e.target.closest('[data-link-ok]')) {
                terapkanLink();
                return;
            }
            if (e.target.closest('[data-link-batal]')) {
                tutupPop();
                return;
            }

            if (e.target.closest('[data-image-ok]')) {
                terapkanGambar();
                return;
            }
            if (e.target.closest('[data-video-ok]')) {
                terapkanVideo();
                return;
            }
            if (e.target.closest('[data-file-ok]')) {
                terapkanFile();
                return;
            }

            var menuTabel = e.target.closest('[data-ed-table]');
            if (menuTabel) {
                aksiTabel(menuTabel.getAttribute('data-ed-table'));
                tutupPop();
                return;
            }

            var btn = e.target.closest('button[data-ed-cmd]');
            if (btn) {
                var cmd = btn.getAttribute('data-ed-cmd');
                if (cmd === 'source') {
                    toggleSumber();
                    return;
                }
                pulihkanSeleksi();
                jalankan(cmd, btn.getAttribute('data-ed-val') || null);
                if (btn.closest('.ed-pop')) {
                    tutupPop();
                }
                return;
            }

            if (e.target.closest('.ed-pop')) {
                return;
            }

            if (e.target.closest('[data-editor-area]') || e.target.closest('.editor-source')) {
                tutupPop();
            }
        });

        wadah.addEventListener('change', function (e) {
            var sabit = e.target.closest('[data-ed-cmd].ed-fmt, [data-ed-cmd].ed-font');
            if (!sabit) {
                return;
            }
            var cmd = sabit.getAttribute('data-ed-cmd');
            var val = sabit.value;
            if (!val) {
                perbaruiStatusToolbar();
                return;
            }
            pulihkanSeleksi();
            jalankan(cmd, val);
        });
    }

    Array.prototype.forEach.call(document.querySelectorAll('[data-editor]'), pasangEditor);

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.querySelectorAll) {
            return;
        }
        Array.prototype.forEach.call(form.querySelectorAll('[data-editor]'), function (wadah) {
            var area = wadah.querySelector('[data-editor-area]');
            var teks = wadah.querySelector('textarea.editor-sync');
            if (area && teks) {
                teks.value = bersihkanHtml(area);
            }
        });
    });

    document.addEventListener('click', function (e) {
        Array.prototype.forEach.call(document.querySelectorAll('.dropdown.open'), function (d) {
            if (!d.contains(e.target)) {
                d.classList.remove('open');
            }
        });
        Array.prototype.forEach.call(document.querySelectorAll('.ed-pop-wrap.open'), function (p) {
            if (!p.contains(e.target)) {
                p.classList.remove('open');
            }
        });
    });
})();
