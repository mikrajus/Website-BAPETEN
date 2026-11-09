function openEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.add('open');
}

function closeEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.remove('open');
}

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

function filterStrategicSection(mode, btn) {
    document.querySelectorAll('.s-filter-btn').forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');

    const leftCol = document.getElementById('strategicLeftCol');
    const rightCol = document.getElementById('strategicRightCol');
    const grid = document.getElementById('strategicGrid');
    if (!leftCol || !rightCol || !grid) return;

    leftCol.style.display = mode === 'berita' ? 'none' : 'block';
    rightCol.style.display = mode === 'siaran' ? 'none' : 'block';
    grid.style.gridTemplateColumns = mode === 'semua' ? '' : '1fr';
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
}

function switchSubTab(subName, btn) {
    activateTabGroup('.subnav-btn', '.sub-pane', 'sub-' + subName, btn);
}

function switchLayananTab(tabName, btn) {
    activateTabGroup('.ltab-btn', '.l-pane', 'lpane-' + tabName, btn);
}

function switchIcTab(name, btn) {
    activateTabGroup('.ic-tab-btn', '.ic-pane', 'ic-' + name, btn);
}

function switchPerizinanSub(subName, btn) {
    document.querySelectorAll('.l-side-btn').forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    const frzr = document.getElementById('perizinan-sub-frzr');
    const ibn = document.getElementById('perizinan-sub-ibn');
    if (frzr) frzr.classList.toggle('is-hidden', subName !== 'frzr');
    if (ibn) ibn.classList.toggle('is-hidden', subName !== 'ibn');
}

function toggleOrgView(mode, btn) {
    document.querySelectorAll('.org-mode-btn').forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    const vis = document.getElementById('org-view-visual');
    const lst = document.getElementById('org-view-list');
    if (vis) vis.classList.toggle('is-hidden', mode !== 'visual');
    if (lst) lst.classList.toggle('is-hidden', mode !== 'list');
}

function openPejabatModal(role, name, rank, desc) {
    const map = { pmRole: role, pmName: name, pmRank: rank, pmDesc: desc };
    Object.keys(map).forEach(function (id) {
        const el = document.getElementById(id);
        if (el) el.innerText = map[id];
    });
    const m = document.getElementById('pejabatModal');
    if (m) m.classList.add('open');
}

function closePejabatModal() {
    const m = document.getElementById('pejabatModal');
    if (m) m.classList.remove('open');
}

function filterUnitList() {
    const q = (document.getElementById('unitSearchInput')?.value || '').toLowerCase();
    document.querySelectorAll('.unit-searchable').forEach(function (el) {
        el.style.display = el.innerText.toLowerCase().includes(q) ? 'flex' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.hero-slide-dynamic[data-bg]').forEach(function (el) {
        const bg = el.getAttribute('data-bg');
        if (bg) el.style.backgroundImage = "url('" + bg + "')";
    });
    if (document.getElementById('heroSlider')) {
        setInterval(function () { moveSlide(1); }, 6500);
    }
});

