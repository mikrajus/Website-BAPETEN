(function () {
    if (!window.BAPETEN_I18N) {
        const i18nEl = document.getElementById('bapeten-i18n-data');
        if (i18nEl && i18nEl.textContent) {
            try {
                window.BAPETEN_I18N = JSON.parse(i18nEl.textContent);
            } catch (e) {
                window.BAPETEN_I18N = {};
            }
        }
    }
})();

// Modal darurat 24 jam
function openEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.add('open');
}

function closeEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.remove('open');
}

// Hero slider beranda
let currentSlideIdx = 0;
let heroSlideTimer = null;

function startHeroSlideTimer() {
    if (heroSlideTimer) {
        clearInterval(heroSlideTimer);
        heroSlideTimer = null;
    }
    const slides = document.querySelectorAll('#heroSlider .hero-slide');
    if (slides.length > 1) {
        heroSlideTimer = setInterval(function () { goToSlide(currentSlideIdx + 1); }, 6500);
    }
}

function goToSlide(idx) {
    const slides = document.querySelectorAll('#heroSlider .hero-slide');
    if (!slides.length) return;
    if (slides[currentSlideIdx]) {
        slides[currentSlideIdx].classList.remove('active');
    }
    currentSlideIdx = ((idx % slides.length) + slides.length) % slides.length;
    slides[currentSlideIdx].classList.add('active');
}

function moveSlide(step) {
    goToSlide(currentSlideIdx + step);
    startHeroSlideTimer();
}

// Pembaca suara & bagikan artikel
function isEnglishLocale() {
    return document.body?.dataset?.locale === 'en';
}

function i18nText(key) {
    return (window.BAPETEN_I18N && typeof window.BAPETEN_I18N[key] === 'string')
        ? window.BAPETEN_I18N[key]
        : '';
}

let activeSpeechButton = null;
let activeSpeechToken = 0;

function setSpeechButtonState(btnEl, isSpeaking) {
    if (!btnEl) return;
    const listenLabel = i18nText('listen');
    const stopLabel = i18nText('stop');
    btnEl.classList.toggle('is-speaking', isSpeaking);
    btnEl.setAttribute('aria-pressed', isSpeaking ? 'true' : 'false');
    btnEl.innerHTML = isSpeaking
        ? '<i class="fa fa-stop" aria-hidden="true"></i> ' + stopLabel
        : '<i class="fa fa-volume-up" aria-hidden="true"></i> ' + listenLabel;
}

function stopActiveSpeech() {
    activeSpeechToken += 1;
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }
    if (activeSpeechButton) {
        setSpeechButtonState(activeSpeechButton, false);
        activeSpeechButton = null;
    }
}

function toggleSpeech(btnEl, text) {
    if (!('speechSynthesis' in window)) {
        alert(i18nText('tts_unsupported'));
        return;
    }

    const isSameActive = btnEl && activeSpeechButton === btnEl && btnEl.classList.contains('is-speaking');
    stopActiveSpeech();
    if (isSameActive) return;

    const cleanText = String(text || '').trim();
    if (!cleanText) return;

    const token = activeSpeechToken;
    const utterance = new SpeechSynthesisUtterance(cleanText);
    utterance.lang = isEnglishLocale() ? 'en-US' : 'id-ID';

    const resetIfCurrent = function () {
        if (token !== activeSpeechToken) return;
        if (activeSpeechButton) {
            setSpeechButtonState(activeSpeechButton, false);
            activeSpeechButton = null;
        }
    };

    utterance.onend = resetIfCurrent;
    utterance.onerror = resetIfCurrent;

    activeSpeechButton = btnEl || null;
    setSpeechButtonState(activeSpeechButton, true);
    window.speechSynthesis.speak(utterance);
}

function speakFeatured(btnEl) {
    const targetBtn = btnEl || document.querySelector('button[onclick*="speakFeatured"]');
    const t = document.getElementById('featuredSpeechTitle')?.innerText || '';
    const d = document.getElementById('featuredSpeechDesc')?.innerText || '';
    toggleSpeech(targetBtn, (t + '. ' + d).trim());
}

function speakArticle(btnEl) {
    const targetBtn = btnEl || document.querySelector('.btn-listen-article');
    const title = document.getElementById('articleTitle')?.innerText || '';
    const body = document.getElementById('articleBody')?.innerText || '';
    toggleSpeech(targetBtn, (title + '. ' + body.substring(0, 600)).trim());
}

window.addEventListener('pagehide', stopActiveSpeech);
window.addEventListener('beforeunload', stopActiveSpeech);

function shareArticle(url) {
    if (navigator.share) {
        navigator.share({ title: document.title, url: url });
    } else if (navigator.clipboard) {
        navigator.clipboard.writeText(url);
        alert(i18nText('link_copied'));
    }
}

// Navigasi tab & sub-tab halaman
function toggleDropdownSubmenu(e, linkEl) {
    e.preventDefault();
    e.stopPropagation();
    const group = linkEl.closest('.dropdown-item-group');
    if (!group) return;

    const parentMenu = group.closest('.dropdown-menu');
    const isOpen = group.classList.contains('open');

    if (parentMenu) {
        parentMenu.querySelectorAll('.dropdown-item-group.open').forEach(function (el) {
            if (el !== group) el.classList.remove('open');
        });
    }

    group.classList.toggle('open', !isOpen);
}

function activateTabGroup(btnSelector, paneSelector, targetId, btn) {
    document.querySelectorAll(btnSelector).forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    document.querySelectorAll(paneSelector).forEach(function (p) { p.classList.remove('active'); });
    const target = document.getElementById(targetId);
    if (target) target.classList.add('active');
}

function switchProfilTab(tabName, btn) {
    activateTabGroup('.ptab-btn', '.tab-pane', 'pane-' + tabName, btn);
    updateBreadcrumb(btn);
}

function updateBreadcrumb(btn) {
    const current = document.getElementById('breadcrumbCurrent');
    if (current && btn) current.textContent = btn.textContent.trim();
}

function switchSubTab(subName, btn) {
    activateTabGroup('.subnav-btn', '.sub-pane', 'sub-' + subName, btn);
}

function switchLayananTab(tabName, btn) {
    activateTabGroup('.ltab-btn', '.l-pane', 'lpane-' + tabName, btn);
    if (btn) {
        const label = btn.dataset.tabLabel || btn.textContent.trim();
        const current = document.getElementById('breadcrumbCurrent');
        const kicker = document.getElementById('layananKickerCurrent');
        if (current) current.textContent = label;
        if (kicker) kicker.textContent = label.toUpperCase();
    }
}

function switchIcTab(name, btn) {
    activateTabGroup('.ic-tab-btn', '.ic-pane', 'ic-' + name, btn);
}

function toggleServiceSubView(paneSelector, viewPrefix, subName, btn) {
    document.querySelectorAll(paneSelector + ' .lp-sub-pill, ' + paneSelector + ' .subnav-btn').forEach(function (b) {
        b.classList.remove('active');
    });
    if (btn) btn.classList.add('active');
    const frzr = document.getElementById(viewPrefix + '-frzr');
    const ibn = document.getElementById(viewPrefix + '-ibn');
    if (frzr) frzr.classList.toggle('is-hidden', subName !== 'frzr');
    if (ibn) ibn.classList.toggle('is-hidden', subName !== 'ibn');
}

function switchPerizinanSub(subKey, btn) {
    switchDynamicLayananSub('lpane-perizinan', 'perizinan-sub-', subKey, btn);
}

function switchInspeksiSub(subKey, btn) {
    switchDynamicLayananSub('lpane-inspeksi', 'inspeksi-sub-', subKey, btn);
}

function switchPenunjukanSub(subKey, btn) {
    switchDynamicLayananSub('lpane-penunjukan', 'penunjukan-sub-', subKey, btn);
}

function switchPekerjaRadiasiSub(subKey, btn) {
    switchDynamicLayananSub('lpane-pekerja-radiasi', 'pekerja-radiasi-sub-', subKey, btn);
}

function switchPetugasIbnSub(subKey, btn) {
    switchDynamicLayananSub('lpane-petugas-ibn', 'petugas-ibn-sub-', subKey, btn);
}

function switchSertifikasiSub(subKey, btn) {
    switchDynamicLayananSub('lpane-sertifikasi', 'sertifikasi-sub-', subKey, btn);
}

function switchDynamicLayananSub(paneId, viewPrefix, subKey, btn) {
    const pane = document.getElementById(paneId);
    if (!pane) return;

    pane.querySelectorAll('.lp-sub-pill').forEach(function (b) {
        b.classList.toggle('active', b.dataset.subKey === subKey);
    });
    if (btn && btn.classList.contains('lp-sub-pill')) {
        btn.classList.add('active');
    }

    pane.querySelectorAll('.lp-penunjukan-sub-view').forEach(function (view) {
        view.classList.toggle('is-hidden', view.id !== viewPrefix + subKey);
    });
}

// Filter & pencarian struktur organisasi
function setOrgDisplayMode(mode, btn) {
    document.querySelectorAll('.org-switch-btn').forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    const visual = document.getElementById('orgViewVisual');
    const list = document.getElementById('orgViewList');
    if (visual) visual.classList.toggle('is-hidden', mode !== 'visual');
    if (list) list.classList.toggle('is-hidden', mode !== 'list');
}

function searchOrgUnits() {
    const query = (document.getElementById('orgUnitSearch')?.value || '').trim().toLowerCase();
    if (query.length > 0) {
        setOrgDisplayMode('list', document.getElementById('btnOrgList'));
    }

    let visibleCount = 0;
    document.querySelectorAll('.org-unit-searchable').forEach(function (row) {
        const match = row.innerText.toLowerCase().includes(query);
        row.style.display = match ? '' : 'none';
        if (match) visibleCount++;
    });

    const empty = document.getElementById('orgEmptyState');
    if (empty) empty.classList.toggle('is-hidden', visibleCount > 0);
}

// Modal profil pejabat pimpinan
function openPimpinanModal(cardEl) {
    if (!cardEl) return;
    const modal = document.getElementById('pimpinanModal');
    const unit = document.getElementById('pimpinanModalUnit');
    const name = document.getElementById('pimpinanModalName');
    const photo = document.getElementById('pimpinanModalPhoto');
    const content = document.getElementById('pimpinanModalContent');
    const source = cardEl.querySelector('.pimpinan-konten-source');

    if (unit) unit.textContent = cardEl.dataset.unit || '';
    if (name) name.textContent = cardEl.dataset.nama || '';
    if (photo) {
        const fotoUrl = (cardEl.dataset.foto || '').trim();
        const photoWrap = photo.closest('.pimpinan-modal-photo');
        if (fotoUrl) {
            photo.src = fotoUrl;
            photo.alt = cardEl.dataset.nama || '';
            photo.hidden = false;
            if (photoWrap) photoWrap.hidden = false;
        } else {
            photo.removeAttribute('src');
            photo.alt = '';
            photo.hidden = true;
            if (photoWrap) photoWrap.hidden = true;
        }
    }
    if (content && source) content.innerHTML = source.innerHTML;
    if (modal) modal.classList.add('open');
}

function closePimpinanModal() {
    const modal = document.getElementById('pimpinanModal');
    if (modal) modal.classList.remove('open');
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closePimpinanModal();
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.hero-slide-dynamic[data-bg]').forEach(function (el) {
        const bg = el.getAttribute('data-bg');
        if (bg) el.style.backgroundImage = "url('" + bg + "')";
    });
    const heroSlider = document.getElementById('heroSlider');
    if (heroSlider) {
        startHeroSlideTimer();
        heroSlider.addEventListener('mouseenter', function () {
            if (heroSlideTimer) { clearInterval(heroSlideTimer); heroSlideTimer = null; }
        });
        heroSlider.addEventListener('mouseleave', startHeroSlideTimer);
    }
});

// Indikator progress perpindahan halaman
(function () {
    let progressBar = null;

    function getProgressBar() {
        if (!progressBar) {
            progressBar = document.createElement('div');
            progressBar.id = 'pageProgressIndicator';
            document.body.appendChild(progressBar);
        }
        return progressBar;
    }

    function startProgress() {
        const bar = getProgressBar();
        bar.classList.remove('finished');
        requestAnimationFrame(function () {
            bar.classList.add('loading');
        });
    }

    function finishProgress() {
        if (!progressBar) return;
        progressBar.classList.remove('loading');
        progressBar.classList.add('finished');
        setTimeout(function () {
            if (progressBar) {
                progressBar.classList.remove('loading', 'finished');
            }
        }, 220);
    }

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented) return;
        const link = e.target.closest('a');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href) return;

        if (
            link.target === '_blank' ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            e.ctrlKey || e.metaKey || e.shiftKey
        ) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.origin);
        } catch (err) {
            return;
        }

        if (targetUrl.origin !== window.location.origin) return;
        if (targetUrl.href === window.location.href) return;

        startProgress();
    });

    window.addEventListener('pageshow', function () {
        finishProgress();
    });
})();

// Pelacak durasi baca berita per pengguna (localStorage, tanpa beban tambahan ke server)
(function () {
    const STORAGE_KEY = 'bapeten_article_read_time_v1';
    const MAX_STORED_ARTICLES = 100;

    function loadStore() {
        try {
            const raw = window.localStorage.getItem(STORAGE_KEY);
            if (!raw) return {};
            const parsed = JSON.parse(raw);
            return parsed && typeof parsed === 'object' ? parsed : {};
        } catch (err) {
            return {};
        }
    }

    function saveStore(store) {
        try {
            const entries = Object.entries(store);
            if (entries.length > MAX_STORED_ARTICLES) {
                entries.sort(function (a, b) {
                    return (b[1]?.t || 0) - (a[1]?.t || 0);
                });
                store = Object.fromEntries(entries.slice(0, MAX_STORED_ARTICLES));
            }
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(store));
        } catch (err) {
            // Abaikan apabila localStorage dinonaktifkan (mode privat / kuota penuh)
        }
    }

    function getReadSeconds(postId) {
        const store = loadStore();
        const entry = store[String(postId)];
        return entry && Number.isFinite(entry.s) && entry.s > 0 ? Math.floor(entry.s) : 0;
    }

    function setReadSeconds(postId, seconds) {
        const store = loadStore();
        store[String(postId)] = {
            s: Math.max(0, Math.floor(seconds)),
            t: Date.now()
        };
        saveStore(store);
    }

    function formatCardDuration(seconds) {
        const total = Math.max(0, Math.floor(seconds));
        if (total === 0) {
            return i18nText('read_zero');
        }
        if (total < 60) {
            return i18nText('read_under_min');
        }
        const mins = Math.floor(total / 60);
        return i18nText('read_prefix') + mins + i18nText('read_suffix');
    }

    function renderCardDurations() {
        const nodes = document.querySelectorAll('[data-read-duration-post]');
        if (!nodes.length) return;

        nodes.forEach(function (el) {
            const postId = el.getAttribute('data-read-duration-post');
            if (!postId) return;

            const seconds = getReadSeconds(postId);
            const textNode = el.querySelector('[data-read-duration-text]');
            if (textNode) {
                textNode.textContent = formatCardDuration(seconds);
            }
            el.classList.toggle('has-read', seconds > 0);
        });
    }

    // Hitung durasi baca berbasis selisih timestamp (tanpa setInterval / polling per detik)
    function initDetailReadTracker() {
        const trackerEl = document.querySelector('[data-read-tracker-post]');
        if (!trackerEl) return;

        const postId = trackerEl.getAttribute('data-read-tracker-post');
        if (!postId) return;

        let activeSinceMs = document.visibilityState === 'visible' ? Date.now() : null;

        function flushActiveTime() {
            if (activeSinceMs === null) return;
            const deltaSeconds = Math.floor((Date.now() - activeSinceMs) / 1000);
            activeSinceMs = null;

            if (deltaSeconds > 0) {
                setReadSeconds(postId, getReadSeconds(postId) + deltaSeconds);
            }
        }

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'hidden') {
                flushActiveTime();
            } else if (activeSinceMs === null) {
                activeSinceMs = Date.now();
            }
        });

        window.addEventListener('pageshow', function () {
            if (document.visibilityState === 'visible' && activeSinceMs === null) {
                activeSinceMs = Date.now();
            }
        });

        window.addEventListener('pagehide', flushActiveTime);
        window.addEventListener('beforeunload', flushActiveTime);
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderCardDurations();
        initDetailReadTracker();
        initDetailGallery();
    });

    function initDetailGallery() {
        const gallery = document.querySelector('[data-detail-gallery]');
        if (!gallery) return;

        const mainImg = gallery.querySelector('[data-detail-gallery-main]');
        const thumbs = Array.prototype.slice.call(gallery.querySelectorAll('[data-detail-gallery-thumb]'));
        const prevBtn = gallery.querySelector('[data-detail-gallery-prev]');
        const nextBtn = gallery.querySelector('[data-detail-gallery-next]');
        if (!mainImg || thumbs.length < 2) return;

        let activeIndex = 0;

        function showSlide(nextIdx) {
            activeIndex = (nextIdx + thumbs.length) % thumbs.length;
            const target = thumbs[activeIndex];
            const nextSrc = target.getAttribute('data-src');
            if (nextSrc) {
                mainImg.src = nextSrc;
            }
            thumbs.forEach(function (btn, idx) {
                const isActive = idx === activeIndex;
                btn.classList.toggle('active', isActive);
                btn.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        }

        thumbs.forEach(function (btn, idx) {
            btn.addEventListener('click', function () {
                showSlide(idx);
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                showSlide(activeIndex - 1);
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                showSlide(activeIndex + 1);
            });
        }

        gallery.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                showSlide(activeIndex - 1);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                showSlide(activeIndex + 1);
            }
        });
    }

    window.addEventListener('pageshow', renderCardDurations);
    window.addEventListener('focus', renderCardDurations);
    window.addEventListener('storage', function (e) {
        if (e.key === STORAGE_KEY) {
            renderCardDurations();
        }
    });
})();
