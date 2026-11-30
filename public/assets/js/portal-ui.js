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

// Pembaca suara & bagikan artikel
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

function switchPerizinanSub(subName, btn) {
    toggleServiceSubView('#lpane-perizinan', 'perizinan-sub', subName, btn);
}

function switchInspeksiSub(subName, btn) {
    toggleServiceSubView('#lpane-inspeksi', 'inspeksi-sub', subName, btn);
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
