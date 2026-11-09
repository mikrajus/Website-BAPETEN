/**
 * BAPETEN Public Portal UI & Accessibility Controller
 */
function openEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.add('open');
}

function closeEmergencyModal() {
    const el = document.getElementById('emergencyModal');
    if (el) el.classList.remove('open');
}

function toggleA11yPanel() {
    const el = document.getElementById('a11yPanel');
    if (el) el.classList.toggle('open');
}

function toggleA11yMode(cls, enabled) {
    document.body.classList.toggle(cls, enabled);
    if (cls === 'a11y-screenreader' && enabled && 'speechSynthesis' in window) {
        const isEn = window.IS_ENGLISH === true;
        const msg = new SpeechSynthesisUtterance(
            isEn
                ? 'Screen reader mode enabled. Click on any text to listen.'
                : 'Mode pembaca layar aktif. Klik pada teks untuk mendengarkan.'
        );
        msg.lang = isEn ? 'en-US' : 'id-ID';
        window.speechSynthesis.cancel();
        window.speechSynthesis.speak(msg);
    }
}

document.addEventListener('mousemove', function (e) {
    if (document.body.classList.contains('a11y-adhd')) {
        const g = document.getElementById('adhd-guide');
        if (g) g.style.top = (e.clientY - 18) + 'px';
    }
});

document.addEventListener('click', function (e) {
    if (document.body.classList.contains('a11y-screenreader') && 'speechSynthesis' in window) {
        const txt = e.target.innerText || e.target.getAttribute('aria-label');
        if (txt && txt.trim().length > 0 && txt.length < 300) {
            const isEn = window.IS_ENGLISH === true;
            const u = new SpeechSynthesisUtterance(txt.trim());
            u.lang = isEn ? 'en-US' : 'id-ID';
            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(u);
        }
    }
});

// Bilingual Translation Dictionary for Inner Content
const BAPETEN_EN_DICT = {
    'PROFIL INSTITUSI': 'INSTITUTIONAL PROFILE',
    'Profil Resmi Badan Pengawas Tenaga Nuklir (BAPETEN)': 'Official Profile of the Nuclear Energy Regulatory Agency (BAPETEN)',
    'Lembaga Pemerintah Nonkementerian yang bertugas melaksanakan pengawasan pemanfaatan tenaga nuklir di Indonesia demi keselamatan, keamanan, dan ketenteraman masyarakat.': 'Non-Ministerial Government Agency tasked with supervising the utilization of nuclear energy in Indonesia for public safety, security, and peace of mind.',
    'Tentang BAPETEN': 'About BAPETEN',
    'Struktur Organisasi': 'Organizational Structure',
    'Ruang Lingkup': 'Scope of Supervision',
    'Arti Logo': 'Logo Meaning',
    'Program Prioritas': 'Priority Programs',
    'Sejarah': 'History',
    'Visi Misi': 'Vision & Mission',
    'Visi dan Misi': 'Vision and Mission',
    'Tugas dan Fungsi': 'Duties and Functions',
    'Bagan Visual': 'Visual Chart',
    'Daftar Unit Kerja': 'Organizational Units',
    'Struktur Organisasi BAPETEN': 'BAPETEN Organizational Structure',
    'Klik pada unit kerja atau nama pejabat untuk melihat profil lengkap pejabat.': 'Click on any organizational unit or official name to view the complete profile.',
    'Ruang Lingkup Pengawasan BAPETEN': 'BAPETEN Supervision Scope',
    'Makna & Filosofi Lambang BAPETEN': 'Meaning & Philosophy of BAPETEN Emblem',
    'Program Prioritas Strategis BAPETEN': 'BAPETEN Strategic Priority Programs',
    'LAYANAN PUBLIK': 'PUBLIC SERVICES',
    'Pelayanan Publik & Pengawasan Ketenaganukliran': 'Public Services & Nuclear Regulatory Supervision',
    'Akses terpadu layanan perizinan daring (B@LIS 2.5), inspeksi keselamatan, penunjukan lembaga uji, serta sertifikasi kompetensi personel radiasi dan instalasi nuklir.': 'Integrated access to online licensing (B@LIS 2.5), safety inspection, testing institution designation, and competency certification for radiation personnel and nuclear installations.',
    'Perizinan': 'Licensing',
    'Inspeksi': 'Inspection',
    'Penunjukan Sertifikasi': 'Testing Designation',
    'Pekerja Radiasi': 'Radiation Workers',
    'Petugas IBN': 'Nuclear Officers',
    'Sertifikasi': 'Certification',
    'FRZR (Radiasi & Medik)': 'FRZR (Radiation & Medical)',
    'IBN (Instalasi Nuklir)': 'IBN (Nuclear Installations)',
    'Perizinan Fasilitas Radiasi dan Zat Radioaktif (FRZR)': 'Licensing of Radiation Facilities and Radioactive Materials (FRZR)',
    'Perizinan Instalasi dan Bahan Nuklir (IBN)': 'Licensing of Nuclear Installations and Materials (IBN)',
    'Inspeksi Keselamatan & Keamanan Ketenaganukliran': 'Nuclear Safety & Security Inspection',
    'Penunjukan Lembaga Uji & Lembaga Pelatihan': 'Designation of Testing & Training Institutions',
    'Sertifikasi Kompetensi Pekerja Radiasi (PPR)': 'Radiation Protection Officer (RPO) Competency Certification',
    'Sertifikasi Petugas Instalasi dan Bahan Nuklir (IBN)': 'Nuclear Installation Officer Certification',
    'Sertifikasi Zat Radioaktif, Bungkusan & Peralatan Radiasi': 'Certification of Radioactive Materials, Packages & Radiation Equipment',
    'INFORMASI PUBLIK': 'PUBLIC INFORMATION',
    'Publikasi Resmi BAPETEN': 'BAPETEN Official Publications',
    'Berita pengawasan terkini, siaran pers resmi, pengumuman, pojok literasi nuklir, serta informasi pengawasan Pembangkit Listrik Tenaga Nuklir (PLTN).': 'Latest regulatory news, official press releases, announcements, nuclear literacy corner, and Nuclear Power Plant (NPP) supervision updates.',
    'Baca Selengkapnya': 'Read More',
    'Berita Lainnya': 'Other News',
    'Lihat Semua': 'View All',
    'Beranda': 'Home',
    'Publikasi': 'Publications',
    'Detail Berita': 'News Detail',
    'Dengarkan': 'Listen',
    'Bagikan': 'Share',
    'Cari': 'Search',
    'Syarat dan Kondisi Penggunaan Portal Resmi BAPETEN': 'Terms and Conditions of BAPETEN Official Portal',
    'Ketentuan hukum, hak cipta, dan kebijakan privasi penggunaan situs web resmi Badan Pengawas Tenaga Nuklir.': 'Legal provisions, copyright, and privacy policy for using the official website of the Nuclear Energy Regulatory Agency.',
    'Kontak Kami': 'Contact Us',
    'Hubungi kantor pusat, loket pelayanan perizinan, atau layanan kehumasan Badan Pengawas Tenaga Nuklir.': 'Contact the head office, licensing service desk, or public relations of the Nuclear Energy Regulatory Agency.',
    'Kantor BAPETEN': 'BAPETEN Head Office',
    'Loket Perizinan DPFRZR': 'DPFRZR Licensing Desk',
    'Hubungan Masyarakat & PPID': 'Public Relations & PPID',
    'Misi BAPETEN': 'BAPETEN Missions',
    'Penguatan Regulasi & Standar': 'Strengthening Regulations & Standards',
    'Perizinan & Inspeksi Prima': 'Excellent Licensing & Inspection',
    'Kesiapsiagaan Darurat Nuklir': 'Nuclear Emergency Preparedness',
    'Tata Kelola Birokrasi Bersih': 'Clean Bureaucratic Governance',
    'Perumusan Kebijakan Nasional': 'National Policy Formulation',
    'Penyelenggaraan Perizinan': 'Licensing Administration',
    'Pelaksanaan Inspeksi & Penegakan': 'Inspection & Law Enforcement',
    'Garda Aman (Safeguards)': 'Nuclear Safeguards',
    'PIMPINAN TERTINGGI': 'TOP LEADERSHIP',
    'KEPALA BAPETEN': 'CHAIRMAN OF BAPETEN',
    'SEKRETARIAT UTAMA': 'MAIN SECRETARIAT',
    'DEPUTI PERIZINAN & INSPEKSI': 'DEPUTY FOR LICENSING & INSPECTION',
    'DEPUTI PENGKAJIAN KESELAMATAN': 'DEPUTY FOR NUCLEAR SAFETY ASSESSMENT',
    '1. PERATURAN (REGULASI)': '1. REGULATIONS',
    '2. PERIZINAN (LICENSING)': '2. LICENSING',
    '3. INSPEKSI (INSPECTION)': '3. INSPECTION',
    'Bidang Kesehatan (Medik)': 'Healthcare (Medical) Sector',
    'Bidang Industri & Penelitian': 'Industrial & Research Sector',
    'DATA IZIN BERDASARKAN PROVINSI (AKTIF)': 'ACTIVE LICENSES BY PROVINCE',
    'Total Nasional: 18.420 Izin Aktif': 'National Total: 18,420 Active Licenses',
    'Portal Perizinan Daring B@LIS 2.5': 'B@LIS 2.5 Online Licensing Portal',
    'Buka Portal B@LIS': 'Open B@LIS Portal',
    'Inspeksi FRZR (Medik & Industri)': 'FRZR Inspection (Medical & Industrial)',
    'Inspeksi IBN & Safeguards': 'IBN & Safeguards Inspection',
    'Lembaga Uji Kesesuaian (LUK)': 'Compliance Testing Institutions (LUK)',
    'Laboratorium Dosimetri & Kalibrasi': 'Dosimetry & Calibration Laboratories',
    'PPR Bidang Kesehatan (Medik)': 'Medical Radiation Protection Officer (RPO)',
    'PPR & Pekerja Radiasi Industri': 'Industrial RPO & Radiation Workers',
    'Operator & Supervisor Reaktor': 'Reactor Operators & Supervisors',
    'Petugas Proteksi & Perawatan IBN': 'IBN Protection & Maintenance Officers',
    'Penerimaan Ketentuan': 'Acceptance of Terms',
    'Hak Kekayaan Intelektual & Kutipan Informasi': 'Intellectual Property & Information Citation',
    'Keakuratan Informasi Regulasi': 'Regulatory Information Accuracy',
    'Keamanan Sistem & Larangan Penyalahgunaan': 'System Security & Prohibition of Misuse',
    'Tautan ke Situs Eksternal': 'Links to External Websites',
    'Perlindungan Data Pengunjung': 'Visitor Data Protection',
    'Perubahan Ketentuan & Hukum yang Berlaku': 'Changes to Terms & Governing Law',
    'Gedung A (Kuningan)': 'Building A (Kuningan)',
    'Gedung B & C (Hayam Wuruk)': 'Building B & C (Hayam Wuruk)',
    'Telepon & Faksimile': 'Telephone & Facsimile',
    'Lokasi Layanan Tatap Muka & Konsultasi': 'Walk-in Service & Consultation Location',
    'Jam Pelayanan': 'Service Hours',
    'Email Resmi': 'Official Email',
    'Hotline Kedaruratan Nuklir 24 Jam': '24-Hour Nuclear Emergency Hotline'
};

document.addEventListener('DOMContentLoaded', function () {
    if (!window.IS_ENGLISH) return;

    const root = document.getElementById('publicMainContent') || document.body;
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null, false);
    let node;
    while ((node = walker.nextNode())) {
        const raw = node.nodeValue.trim();
        if (raw && BAPETEN_EN_DICT[raw]) {
            node.nodeValue = node.nodeValue.replace(raw, BAPETEN_EN_DICT[raw]);
        }
    }

    document.querySelectorAll('input[placeholder]').forEach(function (inp) {
        const ph = inp.getAttribute('placeholder');
        if (ph && ph.startsWith('Cari dalam')) {
            inp.setAttribute('placeholder', ph.replace('Cari dalam', 'Search in'));
        } else if (ph && ph.includes('Cari nama')) {
            inp.setAttribute('placeholder', 'Search unit name or position...');
        }
    });
});

