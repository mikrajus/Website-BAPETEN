/**
 * ==============================================================================
 * BAPETEN Public Portal - Modul Interaksi Antarmuka Pengguna (UI Controller)
 * File: portal-ui.js
 * ------------------------------------------------------------------------------
 * Daftar Isi:
 * 1. Modal Siaga Kedaruratan Nuklir 24 Jam
 * 2. Hero Slider Otomatis & Navigasi Slide Beranda
 * 3. Fitur Pembaca Suara (Text-to-Speech) & Berbagi Tautan Artikel
 * 4. Sistem Navigasi Tab & Sub-Tab Modular (Profil, Layanan, I-CoNSEP)
 * 5. Pencarian Unit Kerja & Sakelar Mode Struktur Organisasi
 * 6. Modal Pop-up Biografi Pejabat Pimpinan
 * 7. Transisi Pergantian Halaman Ringan (Client-side Progress Indicator)
 * ==============================================================================
 */

/* ==============================================================================
   1. MODAL SIAGA KEDARURATAN NUKLIR 24 JAM
   ============================================================================== */
function openEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.add('open');
}

function closeEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.remove('open');
}


/* ==============================================================================
   2. HERO SLIDER OTOMATIS & NAVIGASI SLIDE BERANDA
   ============================================================================== */
let currentSlideIdx = 0;

function goToSlide(idx) {
    const slides = document.querySelectorAll('#heroSlider .hero-slide');
    if (!slides.length) return;
    slides[currentSlideIdx].classList.remove('active');
    currentSlideIdx = (idx + slides.length) % slides.length;
    slides[currentSlideIdx].classList.add('active');
}

function moveSlide(step) {
    goToSlide(currentSlideIdx + step);
}


/* ==============================================================================
   3. FITUR PEMBACA SUARA (TEXT-TO-SPEECH) & BERBAGI ARTIKEL
   ============================================================================== */
function isEnglishLocale() {
    return document.body?.dataset?.locale === 'en';
}

function speakFeatured() {
    if (!('speechSynthesis' in window)) {
        alert('Browser Anda tidak mendukung fitur pembaca suara.');
        return;
    }
    const t = document.getElementById('featuredSpeechTitle')?.innerText || '';
    const d = document.getElementById('featuredSpeechDesc')?.innerText || '';
    window.speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(t + '. ' + d);
    u.lang = isEnglishLocale() ? 'en-US' : 'id-ID';
    window.speechSynthesis.speak(u);
}

function speakArticle() {
    if (!('speechSynthesis' in window)) return;
    const title = document.getElementById('articleTitle')?.innerText || '';
    const body = document.getElementById('articleBody')?.innerText || '';
    window.speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(title + '. ' + body.substring(0, 600));
    u.lang = isEnglishLocale() ? 'en-US' : 'id-ID';
    window.speechSynthesis.speak(u);
}

function shareArticle(url) {
    if (navigator.share) {
        navigator.share({ title: document.title, url: url });
    } else if (navigator.clipboard) {
        navigator.clipboard.writeText(url);
        alert('Tautan berita berhasil disalin ke clipboard!');
    }
}


/* ==============================================================================
   4. SISTEM NAVIGASI TAB & SUB-TAB MODULAR (PROFIL, LAYANAN, I-CONSEP)
   ============================================================================== */
/**
 * Helper generik untuk mengaktifkan satu tombol dan satu panel tab dalam satu grup.
 */
function activateTabGroup(btnSelector, paneSelector, targetId, btn) {
    document.querySelectorAll(btnSelector).forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    document.querySelectorAll(paneSelector).forEach(function (p) { p.classList.remove('active'); });
    const target = document.getElementById(targetId);
    if (target) target.classList.add('active');
}

/**
 * Navigasi menu utama halaman Profil (/profil).
 */
function switchProfilTab(tabName, btn) {
    activateTabGroup('.ptab-btn', '.tab-pane', 'pane-' + tabName, btn);
    updateBreadcrumb(btn);
}

function updateBreadcrumb(btn) {
    const current = document.getElementById('breadcrumbCurrent');
    if (current && btn) current.textContent = btn.textContent.trim();
}

/**
 * Navigasi sub-menu pada tab Tentang BAPETEN (Sejarah, Visi Misi, Tugas & Fungsi).
 */
function switchSubTab(subName, btn) {
    activateTabGroup('.subnav-btn', '.sub-pane', 'sub-' + subName, btn);
}

/**
 * Navigasi menu utama halaman Layanan Publik (/layanan-publik).
 */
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

/**
 * Navigasi tab pada halaman I-CoNSEP (/i-consep).
 */
function switchIcTab(name, btn) {
    activateTabGroup('.ic-tab-btn', '.ic-pane', 'ic-' + name, btn);
}

/**
 * Helper bersama untuk berpindah sub-view FRZR / IBN pada menu Perizinan maupun Inspeksi.
 */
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

function switchPerizinanSub(subName, btn) {
    toggleServiceSubView('#lpane-perizinan', 'perizinan-sub', subName, btn);
}

function switchInspeksiSub(subName, btn) {
    toggleServiceSubView('#lpane-inspeksi', 'inspeksi-sub', subName, btn);
}


/* ==============================================================================
   5. PENCARIAN UNIT KERJA & SAKELAR MODE STRUKTUR ORGANISASI
   ============================================================================== */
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


/* ==============================================================================
   6. MODAL POP-UP BIOGRAFI PEJABAT PIMPINAN
   ============================================================================== */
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
        photo.src = cardEl.dataset.foto || '';
        photo.alt = cardEl.dataset.nama || '';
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
    if (document.getElementById('heroSlider')) {
        setInterval(function () { moveSlide(1); }, 6500);
    }
});


/* ==============================================================================
   7. TRANSISI PERGANTIAN HALAMAN RINGAN (CLIENT-SIDE PROGRESS INDICATOR)
   ============================================================================== */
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

    // Tangani klik navigasi link internal
    document.addEventListener('click', function (e) {
        const link = e.target.closest('a');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href) return;

        // Abaikan link eksternal, tab baru, anchor lokal, download, javascript, mailto, tel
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

        // Hanya jalankan untuk domain internal yang sama
        if (targetUrl.origin !== window.location.origin) return;

        // Jika menuju halaman/hash yang persis sama, abaikan
        if (targetUrl.href === window.location.href) return;

        startProgress();
    });

    // Reset saat halaman dimuat atau dibuka via tombol Back/Forward (BFCache)
    window.addEventListener('pageshow', function () {
        finishProgress();
    });
})();
