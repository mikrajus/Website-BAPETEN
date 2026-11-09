<footer class="site-footer">
    <div class="footer-zi-strip">
        {{ ($isEn ?? false)
            ? 'Integrity Zone, Corruption-Free Area, Clean and Serving Bureaucratic Area'
            : 'Zona Integritas, Wilayah Bebas Korupsi, Wilayah Birokrasi Bersih dan Melayani' }}
    </div>

    <div class="footer-main">
        <div class="container footer-grid">
            <div class="footer-col">
                <h3>{{ ($isEn ?? false) ? 'Nuclear Energy Regulatory Agency (BAPETEN)' : 'Badan Pengawas Tenaga Nuklir' }}</h3>
                <div class="footer-address">
                    Jl. K.H. Abdul Rohim, Kuningan Barat, Mampang Prapatan, Jakarta Selatan, 12710<br>
                    {{ ($isEn ?? false) ? 'Building B & C:' : 'Gedung B & C:' }} Jl. Hayam Wuruk No. 2 - 4, Jakarta Pusat 10120
                </div>
                <ul class="footer-contact-list">
                    <li><i class="fa fa-envelope-o"></i> info@bapeten.go.id</li>
                    <li><i class="fa fa-phone"></i> +(62)(21) 6385 8269-70</li>
                    <li><i class="fa fa-fax"></i> +(62)(21) 6385 8275</li>
                </ul>

                <div class="visitor-stats-title">{{ ($isEn ?? false) ? 'Visitor Statistics' : 'Statistik Pengunjung' }}</div>
                <div class="visitor-stats-boxes">
                    <div class="v-stat-item">
                        <div class="v-label">{{ ($isEn ?? false) ? 'Today' : 'Hari ini' }}</div>
                        <div class="v-num">{{ number_format($visitorStats['today'] ?? 18) }}</div>
                    </div>
                    <div class="v-stat-item">
                        <div class="v-label">{{ ($isEn ?? false) ? 'This Month' : 'Bulan ini' }}</div>
                        <div class="v-num">{{ number_format($visitorStats['month'] ?? 420) }}</div>
                    </div>
                </div>
            </div>

            <div class="footer-col">
                <h3>{{ ($isEn ?? false) ? 'BAPETEN Social Media' : 'Media Sosial BAPETEN' }}</h3>
                <div class="social-icons-row">
                    <a href="https://www.facebook.com/bapeten" target="_blank" rel="noopener" class="social-icon-btn" title="Facebook BAPETEN">
                        <i class="fa fa-facebook"></i>
                    </a>
                    <a href="https://twitter.com/bapeten" target="_blank" rel="noopener" class="social-icon-btn" title="X / Twitter BAPETEN">
                        <i class="fa fa-twitter"></i>
                    </a>
                    <a href="https://www.instagram.com/bapeten" target="_blank" rel="noopener" class="social-icon-btn" title="Instagram BAPETEN">
                        <i class="fa fa-instagram"></i>
                    </a>
                    <a href="https://www.youtube.com/@BAPETENRI" target="_blank" rel="noopener" class="social-icon-btn" title="YouTube BAPETEN">
                        <i class="fa fa-youtube-play"></i>
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h3>{{ ($isEn ?? false) ? 'GPR Articles' : 'Artikel GPR' }}</h3>
                <div class="gpr-card">
                    <div class="gpr-card-header">
                        <span><i class="fa fa-rss" style="color:#f59e0b;margin-right:6px;"></i> {{ ($isEn ?? false) ? 'GPR Komdigi — Government Info' : 'GPR Komdigi — Informasi Pemerintah' }}</span>
                        <span style="font-size:10px;color:#64748b;">{{ ($isEn ?? false) ? 'Latest' : 'Terkini' }}</span>
                    </div>
                    <div class="gpr-list">
                        <a href="{{ route('public.publikasi') }}" class="gpr-item">
                            <div class="gpr-badge"><i class="fa fa-shield"></i></div>
                            <div>
                                <div class="gpr-item-title">{{ ($isEn ?? false) ? 'BAPETEN Strengthens Radiation Safety Supervision in National Healthcare Facilities' : 'BAPETEN Perkuat Pengawasan Keselamatan Radiasi Fasilitas Kesehatan Nasional' }}</div>
                                <div class="gpr-item-date">{{ ($isEn ?? false) ? 'Ministry of Komdigi / GPR • Today' : 'Kementerian Komdigi / GPR • Hari ini' }}</div>
                            </div>
                        </a>
                        <a href="{{ route('public.publikasi') }}" class="gpr-item">
                            <div class="gpr-badge"><i class="fa fa-globe"></i></div>
                            <div>
                                <div class="gpr-item-title">{{ ($isEn ?? false) ? 'National Nuclear Security Synergy through RPM Portals and I-CoNSEP' : 'Sinergi Pengawasan Keamanan Nuklir Nasional melalui Portal RPM dan I-CoNSEP' }}</div>
                                <div class="gpr-item-date">{{ ($isEn ?? false) ? 'Ministry of Komdigi / GPR • Yesterday' : 'Kementerian Komdigi / GPR • Kemarin' }}</div>
                            </div>
                        </a>
                        <a href="{{ route('public.publikasi') }}" class="gpr-item">
                            <div class="gpr-badge"><i class="fa fa-check-circle"></i></div>
                            <div>
                                <div class="gpr-item-title">{{ ($isEn ?? false) ? 'Balis 2.5 Online Licensing Supports Risk-Based Business Ease' : 'Layanan Perizinan Online Balis 2.5 Dukung Kemudahan Berusaha Berbasis Risiko' }}</div>
                                <div class="gpr-item-date">{{ ($isEn ?? false) ? 'Ministry of Komdigi / GPR • 2 days ago' : 'Kementerian Komdigi / GPR • 2 hari lalu' }}</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <div>
                &copy; {{ ($isEn ?? false) ? 'Nuclear Energy Regulatory Agency (BAPETEN) 2026' : 'Badan Pengawas Tenaga Nuklir 2026' }} &nbsp;|&nbsp;
                <a href="{{ route('public.home') }}">{{ ($isEn ?? false) ? 'Sitemap' : 'Peta Situs' }}</a> &nbsp;|&nbsp;
                <a href="{{ route('public.syarat') }}">{{ ($isEn ?? false) ? 'Terms and Conditions' : 'Syarat dan Kondisi' }}</a>
            </div>
            <div>
                <a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                    {{ ($isEn ?? false) ? 'Back to top' : 'Kembali ke atas' }} <i class="fa fa-arrow-up"></i>
                </a>
            </div>
        </div>
    </div>
</footer>

