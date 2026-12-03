/*
 * Admin Inline Image Editor & Pan/Zoom Cropper
 * Mengedit gambar (resize sudut, perataan, serta Pan & Zoom Crop) LANGSUNG di dalam field konten tanpa popup modal.
 * Seluruh handle, canvas crop, dan toolbar diposisikan pada layer overlay terpisah agar HTML konten tetap 100% bersih.
 */
(function () {
    'use strict';

    var PRESETS = [
        { key: 'free', label: 'Asli', ratio: null },
        { key: '16:9', label: '16:9', ratio: 16 / 9 },
        { key: '4:3', label: '4:3', ratio: 4 / 3 },
        { key: '1:1', label: '1:1', ratio: 1 }
    ];

    var MAX_EXPORT_WIDTH = 1600;
    var MIN_IMG_WIDTH = 80;

    var overlayEl = null;
    var toolbarEl = null;
    var badgeEl = null;
    var cropCanvasEl = null;
    var state = null; // { area, img, onUpload, onSync, mode: 'resize'|'crop', crop: {...} }

    function ensureUi() {
        if (overlayEl) {
            return;
        }

        // 1. Frame overlay tepat di atas <img> di dalam field konten
        overlayEl = document.createElement('div');
        overlayEl.className = 'ed-img-overlay';
        overlayEl.hidden = true;
        overlayEl.innerHTML =
            '<canvas class="ed-img-crop-canvas" data-ed-crop-canvas hidden></canvas>' +
            '<div class="ed-img-crop-hint" data-ed-crop-hint hidden>Seret untuk geser (Pan) &middot; Scroll / slider untuk Zoom</div>' +
            '<span class="ed-img-handle nw" data-ed-handle="nw" title="Tarik untuk ubah ukuran"></span>' +
            '<span class="ed-img-handle ne" data-ed-handle="ne" title="Tarik untuk ubah ukuran"></span>' +
            '<span class="ed-img-handle sw" data-ed-handle="sw" title="Tarik untuk ubah ukuran"></span>' +
            '<span class="ed-img-handle se" data-ed-handle="se" title="Tarik untuk ubah ukuran"></span>' +
            '<span class="ed-img-handle w" data-ed-handle="w" title="Tarik lebar"></span>' +
            '<span class="ed-img-handle e" data-ed-handle="e" title="Tarik lebar"></span>' +
            '<span class="ed-img-size-badge" data-ed-size-badge></span>';
        document.body.appendChild(overlayEl);

        cropCanvasEl = overlayEl.querySelector('[data-ed-crop-canvas]');
        badgeEl = overlayEl.querySelector('[data-ed-size-badge]');

        // 2. Toolbar mengambang tepat di atas gambar
        toolbarEl = document.createElement('div');
        toolbarEl.className = 'ed-img-bar';
        toolbarEl.hidden = true;
        document.body.appendChild(toolbarEl);

        bindOverlayEvents();
        bindToolbarEvents();
        bindGlobalEvents();
    }

    function renderToolbar() {
        if (!toolbarEl || !state) {
            return;
        }

        if (state.mode === 'crop') {
            var ratioBtns = PRESETS.map(function (p) {
                var act = state.crop && state.crop.ratioKey === p.key ? ' active' : '';
                return '<button type="button" class="ed-img-btn' + act + '" data-bar-ratio="' + p.key + '">' + p.label + '</button>';
            }).join('');

            var zoomPct = state.crop ? Math.round(state.crop.zoom * 100) : 100;
            var zoomVal = state.crop ? state.crop.zoom : 1;

            toolbarEl.className = 'ed-img-bar is-crop-mode';
            toolbarEl.innerHTML =
                '<div class="ed-img-bar-row">' +
                    '<div class="ed-img-bar-grp">' + ratioBtns + '</div>' +
                    '<span class="ed-img-bar-sep"></span>' +
                    '<div class="ed-img-bar-grp ed-img-zoom-grp">' +
                        '<button type="button" class="ed-img-btn" data-bar-zoom-out title="Perkecil"><i class="fa fa-search-minus"></i></button>' +
                        '<input type="range" class="ed-img-zoom-slider" data-bar-zoom min="1" max="3.5" step="0.01" value="' + zoomVal + '">' +
                        '<button type="button" class="ed-img-btn" data-bar-zoom-in title="Perbesar"><i class="fa fa-search-plus"></i></button>' +
                        '<span class="ed-img-zoom-pct" data-bar-zoom-pct>' + zoomPct + '%</span>' +
                    '</div>' +
                    '<span class="ed-img-bar-sep"></span>' +
                    '<div class="ed-img-bar-grp">' +
                        '<button type="button" class="ed-img-btn" data-bar-rot-left title="Putar kiri 90°"><i class="fa fa-undo"></i></button>' +
                        '<button type="button" class="ed-img-btn" data-bar-rot-right title="Putar kanan 90°"><i class="fa fa-repeat"></i></button>' +
                        '<button type="button" class="ed-img-btn" data-bar-reset title="Reset Pan &amp; Zoom"><i class="fa fa-refresh"></i></button>' +
                    '</div>' +
                    '<span class="ed-img-bar-sep"></span>' +
                    '<div class="ed-img-bar-grp">' +
                        '<button type="button" class="ed-img-btn is-apply" data-bar-apply><i class="fa fa-check"></i> Terapkan</button>' +
                        '<button type="button" class="ed-img-btn" data-bar-cancel title="Batal Crop"><i class="fa fa-times"></i> Batal</button>' +
                    '</div>' +
                '</div>' +
                '<div class="ed-img-bar-status" data-bar-status hidden></div>';
            return;
        }

        toolbarEl.className = 'ed-img-bar';
        toolbarEl.innerHTML =
            '<div class="ed-img-bar-row">' +
                '<div class="ed-img-bar-grp">' +
                    '<button type="button" class="ed-img-btn" data-bar-size="25" title="Lebar 25%">25%</button>' +
                    '<button type="button" class="ed-img-btn" data-bar-size="50" title="Lebar 50%">50%</button>' +
                    '<button type="button" class="ed-img-btn" data-bar-size="75" title="Lebar 75%">75%</button>' +
                    '<button type="button" class="ed-img-btn" data-bar-size="100" title="Lebar 100%">100%</button>' +
                '</div>' +
                '<span class="ed-img-bar-sep"></span>' +
                '<div class="ed-img-bar-grp">' +
                    '<button type="button" class="ed-img-btn" data-bar-align="left" title="Rata kiri"><i class="fa fa-align-left"></i></button>' +
                    '<button type="button" class="ed-img-btn" data-bar-align="center" title="Rata tengah"><i class="fa fa-align-center"></i></button>' +
                    '<button type="button" class="ed-img-btn" data-bar-align="right" title="Rata kanan"><i class="fa fa-align-right"></i></button>' +
                '</div>' +
                '<span class="ed-img-bar-sep"></span>' +
                '<div class="ed-img-bar-grp">' +
                    '<button type="button" class="ed-img-btn is-accent" data-bar-crop title="Potong, Geser (Pan) &amp; Zoom langsung di sini"><i class="fa fa-crop"></i> Pan &amp; Zoom Crop</button>' +
                    '<button type="button" class="ed-img-btn is-danger" data-bar-del title="Hapus gambar"><i class="fa fa-trash"></i></button>' +
                '</div>' +
            '</div>';
    }

    function setBarStatus(msg) {
        if (!toolbarEl) {
            return;
        }
        var el = toolbarEl.querySelector('[data-bar-status]');
        if (!el) {
            return;
        }
        if (!msg) {
            el.hidden = true;
            el.textContent = '';
            return;
        }
        el.textContent = msg;
        el.hidden = false;
        positionUi();
    }

    function positionUi() {
        if (!state || !state.img || !document.body.contains(state.img)) {
            deselect();
            return;
        }

        var rect = state.img.getBoundingClientRect();
        var areaRect = state.area.getBoundingClientRect();
        if (rect.width < 4 || rect.height < 4 || rect.bottom < areaRect.top - 10 || rect.top > areaRect.bottom + 10) {
            overlayEl.hidden = true;
            toolbarEl.hidden = true;
            return;
        }

        overlayEl.hidden = false;
        overlayEl.style.top = rect.top + 'px';
        overlayEl.style.left = rect.left + 'px';
        overlayEl.style.width = rect.width + 'px';
        overlayEl.style.height = rect.height + 'px';
        overlayEl.classList.toggle('is-crop-mode', state.mode === 'crop');

        var hintEl = overlayEl.querySelector('[data-ed-crop-hint]');
        if (cropCanvasEl) {
            cropCanvasEl.hidden = state.mode !== 'crop';
        }
        if (hintEl) {
            hintEl.hidden = state.mode !== 'crop';
        }

        if (badgeEl) {
            if (state.mode === 'crop' && state.crop && state.crop.ready) {
                var dims = computeCropOutputDims(state.crop);
                badgeEl.textContent = dims.w + ' × ' + dims.h + ' px';
            } else {
                badgeEl.textContent = Math.round(rect.width) + ' × ' + Math.round(rect.height) + ' px';
            }
        }

        toolbarEl.hidden = false;
        var tbRect = toolbarEl.getBoundingClientRect();
        var tbW = tbRect.width || 320;
        var tbH = tbRect.height || 36;
        var topPos = rect.top - tbH - 8;
        if (topPos < 8) {
            topPos = Math.min(window.innerHeight - tbH - 8, rect.bottom + 8);
        }
        var leftPos = rect.left + (rect.width - tbW) / 2;
        leftPos = Math.max(8, Math.min(window.innerWidth - tbW - 8, leftPos));
        toolbarEl.style.top = topPos + 'px';
        toolbarEl.style.left = leftPos + 'px';

        if (state.mode === 'crop' && state.crop && state.crop.ready) {
            syncCropCanvasSize(rect.width, rect.height);
            renderCropCanvas();
        }
    }

    function applySizePercent(pct) {
        if (!state || !state.img) {
            return;
        }
        state.img.style.width = pct + '%';
        state.img.style.maxWidth = '100%';
        state.img.style.height = 'auto';
        state.img.removeAttribute('width');
        state.img.removeAttribute('height');
        state.onSync();
        positionUi();
    }

    function applyAlignment(align) {
        if (!state || !state.img) {
            return;
        }
        state.img.style.display = 'block';
        state.img.style.float = '';
        if (align === 'center') {
            state.img.style.marginLeft = 'auto';
            state.img.style.marginRight = 'auto';
        } else if (align === 'right') {
            state.img.style.marginLeft = 'auto';
            state.img.style.marginRight = '0';
        } else {
            state.img.style.marginLeft = '0';
            state.img.style.marginRight = 'auto';
        }
        state.img.style.marginTop = '10px';
        state.img.style.marginBottom = '10px';
        state.onSync();
        positionUi();
    }

    // === INLINE PAN & ZOOM CROP ENGINE ===

    function effectiveImgSize(crop) {
        var swapped = (crop.rotation % 180) !== 0;
        return {
            w: swapped ? crop.sourceImg.naturalHeight : crop.sourceImg.naturalWidth,
            h: swapped ? crop.sourceImg.naturalWidth : crop.sourceImg.naturalHeight
        };
    }

    function syncCropCanvasSize(boxW, boxH) {
        var crop = state && state.crop;
        if (!crop || !cropCanvasEl) {
            return;
        }
        var w = Math.max(80, Math.round(boxW));
        var h = Math.max(60, Math.round(boxH));
        var dpr = Math.min(window.devicePixelRatio || 1, 2);

        if (crop.viewW !== w || crop.viewH !== h || crop.dpr !== dpr) {
            cropCanvasEl.width = Math.round(w * dpr);
            cropCanvasEl.height = Math.round(h * dpr);
            cropCanvasEl.style.width = w + 'px';
            cropCanvasEl.style.height = h + 'px';
            crop.viewW = w;
            crop.viewH = h;
            crop.dpr = dpr;
        }

        var eff = effectiveImgSize(crop);
        crop.baseScale = Math.max(w / eff.w, h / eff.h);
        clampCropOffsets(crop);
    }

    function clampCropOffsets(crop) {
        var eff = effectiveImgSize(crop);
        var scale = crop.baseScale * crop.zoom;
        var maxX = Math.max(0, (eff.w * scale - crop.viewW) / 2);
        var maxY = Math.max(0, (eff.h * scale - crop.viewH) / 2);
        crop.offsetX = Math.max(-maxX, Math.min(maxX, crop.offsetX));
        crop.offsetY = Math.max(-maxY, Math.min(maxY, crop.offsetY));
    }

    function computeCropOutputDims(crop) {
        var scale = crop.baseScale * crop.zoom;
        var srcW = crop.viewW / scale;
        var ratio = crop.viewH > 0 ? (crop.viewW / crop.viewH) : 1;
        var outW = Math.max(1, Math.min(Math.round(srcW), MAX_EXPORT_WIDTH));
        var outH = Math.max(1, Math.round(outW / ratio));
        return { w: outW, h: outH };
    }

    function setCropZoom(nextZoom) {
        if (!state || !state.crop || !state.crop.ready) {
            return;
        }
        var crop = state.crop;
        var prev = crop.zoom;
        var clamped = Math.max(1, Math.min(3.5, Math.round(nextZoom * 100) / 100));
        if (prev > 0 && clamped !== prev) {
            var f = clamped / prev;
            crop.offsetX *= f;
            crop.offsetY *= f;
        }
        crop.zoom = clamped;
        clampCropOffsets(crop);
        renderCropCanvas();

        var slider = toolbarEl.querySelector('[data-bar-zoom]');
        var pct = toolbarEl.querySelector('[data-bar-zoom-pct]');
        if (slider) { slider.value = String(clamped); }
        if (pct) { pct.textContent = Math.round(clamped * 100) + '%'; }
        if (badgeEl) {
            var dims = computeCropOutputDims(crop);
            badgeEl.textContent = dims.w + ' × ' + dims.h + ' px';
        }
    }

    function applyCropRatio(key) {
        if (!state || !state.crop || !state.crop.ready) {
            return;
        }
        var crop = state.crop;
        crop.ratioKey = key;
        var preset = PRESETS.find(function (p) { return p.key === key; });
        var targetRatio = preset && preset.ratio ? preset.ratio : null;

        if (!targetRatio) {
            var eff = effectiveImgSize(crop);
            targetRatio = eff.h > 0 ? (eff.w / eff.h) : (16 / 9);
        }

        // Ubah tinggi frame gambar di tempat sesuai rasio pilihan
        var curW = state.img.getBoundingClientRect().width || 400;
        var newH = Math.max(80, Math.round(curW / targetRatio));
        state.img.style.width = Math.round(curW) + 'px';
        state.img.style.height = newH + 'px';
        state.img.style.objectFit = 'cover';

        crop.offsetX = 0;
        crop.offsetY = 0;
        renderToolbar();
        positionUi();
    }

    function renderCropCanvas() {
        var crop = state && state.crop;
        if (!crop || !crop.ready || !cropCanvasEl) {
            return;
        }
        var ctx = cropCanvasEl.getContext('2d');
        if (!ctx) {
            return;
        }
        var w = crop.viewW;
        var h = crop.viewH;
        var dpr = crop.dpr || 1;
        var scale = crop.baseScale * crop.zoom;

        ctx.save();
        ctx.scale(dpr, dpr);
        ctx.fillStyle = '#0f172a';
        ctx.fillRect(0, 0, w, h);

        ctx.save();
        ctx.translate(w / 2 + crop.offsetX, h / 2 + crop.offsetY);
        ctx.rotate((crop.rotation * Math.PI) / 180);
        var dw = crop.sourceImg.naturalWidth * scale;
        var dh = crop.sourceImg.naturalHeight * scale;
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(crop.sourceImg, -dw / 2, -dh / 2, dw, dh);
        ctx.restore();

        // Grid Rule of Thirds
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.45)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        for (var i = 1; i <= 2; i++) {
            var gx = Math.round((w * i) / 3) + 0.5;
            var gy = Math.round((h * i) / 3) + 0.5;
            ctx.moveTo(gx, 0); ctx.lineTo(gx, h);
            ctx.moveTo(0, gy); ctx.lineTo(w, gy);
        }
        ctx.stroke();

        // Penanda sudut emas di dalam field
        var corner = Math.min(18, Math.round(Math.min(w, h) * 0.14));
        ctx.strokeStyle = '#f59e0b';
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(1.5, corner); ctx.lineTo(1.5, 1.5); ctx.lineTo(corner, 1.5);
        ctx.moveTo(w - corner, 1.5); ctx.lineTo(w - 1.5, 1.5); ctx.lineTo(w - 1.5, corner);
        ctx.moveTo(1.5, h - corner); ctx.lineTo(1.5, h - 1.5); ctx.lineTo(corner, h - 1.5);
        ctx.moveTo(w - corner, h - 1.5); ctx.lineTo(w - 1.5, h - 1.5); ctx.lineTo(w - 1.5, h - corner);
        ctx.stroke();

        ctx.restore();
    }

    function enterCropMode() {
        if (!state || !state.img) {
            return;
        }
        var imgEl = state.img;
        var rect = imgEl.getBoundingClientRect();
        var src = imgEl.getAttribute('src') || imgEl.src;

        state.mode = 'crop';
        state.savedStyle = imgEl.getAttribute('style') || '';
        state.crop = {
            sourceImg: null,
            ready: false,
            busy: false,
            ratioKey: 'free',
            zoom: 1,
            rotation: 0,
            offsetX: 0,
            offsetY: 0,
            viewW: Math.max(80, Math.round(rect.width)),
            viewH: Math.max(60, Math.round(rect.height)),
            dpr: 1,
            baseScale: 1,
            mimeType: (/\.png(\?|$)/i.test(src) || /^data:image\/png/i.test(src)) ? 'image/png' : 'image/jpeg'
        };

        renderToolbar();
        setBarStatus('Memuat gambar...');
        positionUi();

        var loader = new Image();
        loader.crossOrigin = 'anonymous';
        loader.onload = function () {
            if (!state || state.mode !== 'crop' || state.img !== imgEl) {
                return;
            }
            state.crop.sourceImg = loader;
            state.crop.ready = true;
            setBarStatus('');
            positionUi();
        };
        loader.onerror = function () {
            if (!state || state.mode !== 'crop') {
                return;
            }
            setBarStatus('Gambar tidak bisa dimuat untuk dipotong.');
        };
        loader.src = src;
    }

    function cancelCropMode() {
        if (!state) {
            return;
        }
        if (state.img && typeof state.savedStyle === 'string') {
            state.img.setAttribute('style', state.savedStyle);
        }
        state.mode = 'resize';
        state.crop = null;
        state.savedStyle = null;
        renderToolbar();
        positionUi();
    }

    function applyInlineCrop() {
        if (!state || !state.crop || !state.crop.ready || state.crop.busy) {
            return;
        }
        var crop = state.crop;
        var targetImg = state.img;
        crop.busy = true;
        setBarStatus('Memotong & menyimpan gambar...');

        var dims = computeCropOutputDims(crop);
        var outCanvas = document.createElement('canvas');
        outCanvas.width = dims.w;
        outCanvas.height = dims.h;
        var ctx = outCanvas.getContext('2d');
        if (!ctx) {
            crop.busy = false;
            setBarStatus('Browser tidak mendukung Canvas.');
            return;
        }

        var scale = crop.baseScale * crop.zoom;
        var ratio = dims.w / crop.viewW;
        var drawScale = scale * ratio;
        var isPng = crop.mimeType === 'image/png';

        if (!isPng) {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, dims.w, dims.h);
        }

        ctx.save();
        ctx.translate(dims.w / 2 + crop.offsetX * ratio, dims.h / 2 + crop.offsetY * ratio);
        ctx.rotate((crop.rotation * Math.PI) / 180);
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(
            crop.sourceImg,
            (-crop.sourceImg.naturalWidth * drawScale) / 2,
            (-crop.sourceImg.naturalHeight * drawScale) / 2,
            crop.sourceImg.naturalWidth * drawScale,
            crop.sourceImg.naturalHeight * drawScale
        );
        ctx.restore();

        var outMime = isPng ? 'image/png' : 'image/jpeg';
        var ext = isPng ? 'png' : 'jpg';

        try {
            outCanvas.toBlob(function (blob) {
                if (!blob) {
                    crop.busy = false;
                    setBarStatus('Gagal membuat file hasil potongan.');
                    return;
                }
                var outFile = new File([blob], 'konten_crop.' + ext, { type: outMime });
                var finalW = Math.round(crop.viewW);

                state.onUpload(outFile, function (newUrl) {
                    targetImg.setAttribute('src', newUrl);
                    targetImg.style.width = finalW + 'px';
                    targetImg.style.maxWidth = '100%';
                    targetImg.style.height = 'auto';
                    targetImg.style.objectFit = '';

                    if (state && state.img === targetImg) {
                        state.mode = 'resize';
                        state.crop = null;
                        state.savedStyle = null;
                        state.onSync();
                        renderToolbar();
                        targetImg.addEventListener('load', function onL() {
                            targetImg.removeEventListener('load', onL);
                            positionUi();
                        });
                        positionUi();
                    }
                }, function (errMsg) {
                    if (state && state.crop) {
                        state.crop.busy = false;
                    }
                    setBarStatus(errMsg || 'Gagal mengunggah hasil potongan.');
                });
            }, outMime, isPng ? undefined : 0.9);
        } catch (err) {
            crop.busy = false;
            setBarStatus('Gambar eksternal diblokir CORS. Unggah gambar dari komputer agar bisa di-crop.');
        }
    }

    // === POINTER EVENTS: RESIZE HANDLES & PAN/ZOOM INSIDE FIELD ===

    function bindOverlayEvents() {
        var dragMode = null; // 'resize' | 'pan'
        var handleDir = null;
        var startX = 0;
        var startY = 0;
        var startW = 0;
        var startH = 0;
        var activePid = null;

        overlayEl.addEventListener('pointerdown', function (e) {
            if (!state || !state.img) {
                return;
            }
            var handle = e.target.closest('[data-ed-handle]');
            if (handle) {
                e.preventDefault();
                e.stopPropagation();
                dragMode = 'resize';
                handleDir = handle.getAttribute('data-ed-handle');
                activePid = e.pointerId;
                var rect = state.img.getBoundingClientRect();
                startX = e.clientX;
                startY = e.clientY;
                startW = rect.width;
                startH = rect.height;
                overlayEl.classList.add('is-resizing');
                if (overlayEl.setPointerCapture) {
                    try { overlayEl.setPointerCapture(e.pointerId); } catch (err) { }
                }
                return;
            }

            if (state.mode === 'crop' && state.crop && state.crop.ready) {
                e.preventDefault();
                e.stopPropagation();
                dragMode = 'pan';
                activePid = e.pointerId;
                startX = e.clientX;
                startY = e.clientY;
                overlayEl.classList.add('is-panning');
                if (overlayEl.setPointerCapture) {
                    try { overlayEl.setPointerCapture(e.pointerId); } catch (err) { }
                }
            }
        });

        overlayEl.addEventListener('pointermove', function (e) {
            if (!dragMode || !state || !state.img || (activePid !== null && e.pointerId !== activePid)) {
                return;
            }
            var dx = e.clientX - startX;
            var dy = e.clientY - startY;

            if (dragMode === 'pan' && state.crop && state.crop.ready) {
                startX = e.clientX;
                startY = e.clientY;
                state.crop.offsetX += dx;
                state.crop.offsetY += dy;
                clampCropOffsets(state.crop);
                renderCropCanvas();
                return;
            }

            if (dragMode === 'resize') {
                var areaW = Math.max(MIN_IMG_WIDTH, state.area.clientWidth - 24);
                var signX = (handleDir === 'nw' || handleDir === 'sw' || handleDir === 'w') ? -1 : 1;
                var nextW = Math.max(MIN_IMG_WIDTH, Math.min(areaW, Math.round(startW + dx * signX)));

                if (state.mode === 'crop' && state.crop && state.crop.ready) {
                    var preset = PRESETS.find(function (p) { return p.key === state.crop.ratioKey; });
                    var nextH;
                    if (preset && preset.ratio) {
                        nextH = Math.max(60, Math.round(nextW / preset.ratio));
                    } else if (handleDir === 'w' || handleDir === 'e') {
                        nextH = Math.round(startH);
                    } else {
                        var signY = (handleDir === 'nw' || handleDir === 'ne') ? -1 : 1;
                        nextH = Math.max(60, Math.min(720, Math.round(startH + dy * signY)));
                    }
                    state.img.style.width = nextW + 'px';
                    state.img.style.height = nextH + 'px';
                    state.img.style.objectFit = 'cover';
                    positionUi();
                } else {
                    state.img.style.width = nextW + 'px';
                    state.img.style.maxWidth = '100%';
                    state.img.style.height = 'auto';
                    state.img.removeAttribute('width');
                    state.img.removeAttribute('height');
                    positionUi();
                }
            }
        });

        function endPointer() {
            if (!dragMode) {
                return;
            }
            var wasResize = dragMode === 'resize';
            dragMode = null;
            handleDir = null;
            overlayEl.classList.remove('is-resizing', 'is-panning');
            if (activePid !== null && overlayEl.releasePointerCapture) {
                try { overlayEl.releasePointerCapture(activePid); } catch (err) { }
            }
            activePid = null;
            if (wasResize && state && state.mode === 'resize') {
                state.onSync();
            }
        }

        overlayEl.addEventListener('pointerup', endPointer);
        overlayEl.addEventListener('pointercancel', endPointer);

        overlayEl.addEventListener('wheel', function (e) {
            if (!state || state.mode !== 'crop' || !state.crop || !state.crop.ready) {
                return;
            }
            e.preventDefault();
            var delta = e.deltaY < 0 ? 0.12 : -0.12;
            setCropZoom(state.crop.zoom + delta);
        }, { passive: false });
    }

    function bindToolbarEvents() {
        toolbarEl.addEventListener('click', function (e) {
            if (!state) {
                return;
            }
            e.stopPropagation();

            var sizeBtn = e.target.closest('[data-bar-size]');
            if (sizeBtn) {
                applySizePercent(parseInt(sizeBtn.getAttribute('data-bar-size'), 10) || 100);
                return;
            }
            var alignBtn = e.target.closest('[data-bar-align]');
            if (alignBtn) {
                applyAlignment(alignBtn.getAttribute('data-bar-align'));
                return;
            }
            if (e.target.closest('[data-bar-crop]')) {
                enterCropMode();
                return;
            }
            if (e.target.closest('[data-bar-del]')) {
                var imgToRemove = state.img;
                var syncFn = state.onSync;
                deselect();
                if (imgToRemove && imgToRemove.parentNode) {
                    imgToRemove.parentNode.removeChild(imgToRemove);
                    syncFn();
                }
                return;
            }

            // Crop mode buttons
            var ratioBtn = e.target.closest('[data-bar-ratio]');
            if (ratioBtn) {
                applyCropRatio(ratioBtn.getAttribute('data-bar-ratio'));
                return;
            }
            if (e.target.closest('[data-bar-zoom-in]') && state.crop) {
                setCropZoom(state.crop.zoom + 0.2);
                return;
            }
            if (e.target.closest('[data-bar-zoom-out]') && state.crop) {
                setCropZoom(state.crop.zoom - 0.2);
                return;
            }
            if (e.target.closest('[data-bar-rot-left]') && state.crop && state.crop.ready) {
                state.crop.rotation = (state.crop.rotation + 270) % 360;
                state.crop.offsetX = 0;
                state.crop.offsetY = 0;
                positionUi();
                return;
            }
            if (e.target.closest('[data-bar-rot-right]') && state.crop && state.crop.ready) {
                state.crop.rotation = (state.crop.rotation + 90) % 360;
                state.crop.offsetX = 0;
                state.crop.offsetY = 0;
                positionUi();
                return;
            }
            if (e.target.closest('[data-bar-reset]') && state.crop && state.crop.ready) {
                state.crop.zoom = 1;
                state.crop.rotation = 0;
                state.crop.offsetX = 0;
                state.crop.offsetY = 0;
                state.crop.ratioKey = 'free';
                if (typeof state.savedStyle === 'string') {
                    state.img.setAttribute('style', state.savedStyle);
                }
                renderToolbar();
                positionUi();
                return;
            }
            if (e.target.closest('[data-bar-apply]')) {
                applyInlineCrop();
                return;
            }
            if (e.target.closest('[data-bar-cancel]')) {
                cancelCropMode();
            }
        });

        toolbarEl.addEventListener('input', function (e) {
            if (e.target && e.target.matches('[data-bar-zoom]') && state && state.crop) {
                setCropZoom(parseFloat(e.target.value) || 1);
            }
        });
    }

    function bindGlobalEvents() {
        window.addEventListener('scroll', positionUi, true);
        window.addEventListener('resize', positionUi);

        document.addEventListener('mousedown', function (e) {
            if (!state) {
                return;
            }
            if (e.target === state.img || overlayEl.contains(e.target) || toolbarEl.contains(e.target)) {
                return;
            }
            if (state.mode === 'crop') {
                cancelCropMode();
            }
            deselect();
        });

        document.addEventListener('keydown', function (e) {
            if (!state) {
                return;
            }
            if (e.key === 'Escape') {
                if (state.mode === 'crop') {
                    cancelCropMode();
                } else {
                    deselect();
                }
            }
        });
    }

    function selectImage(opts) {
        ensureUi();
        if (state && state.mode === 'crop' && state.img !== opts.img) {
            cancelCropMode();
        }
        state = {
            area: opts.area,
            img: opts.img,
            onUpload: opts.onUpload,
            onSync: opts.onSync,
            mode: 'resize',
            crop: null,
            savedStyle: null
        };
        renderToolbar();
        positionUi();
        if (opts.startCrop) {
            enterCropMode();
        }
    }

    function deselect() {
        if (state && state.mode === 'crop' && state.img && typeof state.savedStyle === 'string') {
            state.img.setAttribute('style', state.savedStyle);
        }
        state = null;
        if (overlayEl) {
            overlayEl.hidden = true;
            overlayEl.classList.remove('is-crop-mode', 'is-resizing', 'is-panning');
        }
        if (toolbarEl) {
            toolbarEl.hidden = true;
        }
    }

    window.AdminInlineImageEditor = {
        select: selectImage,
        deselect: deselect,
        reposition: positionUi
    };
})();
