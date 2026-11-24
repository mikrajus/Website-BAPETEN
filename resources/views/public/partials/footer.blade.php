<footer class="site-footer">
    <div class="footer-zi-strip">
        <div class="container footer-zi-inner">
            <div class="footer-zi-badge" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="9" r="6"></circle>
                    <circle cx="12" cy="9" r="2.5"></circle>
                    <path d="M8.5 14.2L7 21l5-2.6L17 21l-1.5-6.8"></path>
                </svg>
            </div>
            <div class="footer-zi-text">
                <div class="footer-zi-title">
                    {{ ($isEn ?? false)
                        ? 'Integrity Zone, Corruption-Free Area, Clean and Serving Bureaucratic Area'
                        : 'Zona Integritas, Wilayah Bebas Korupsi, Wilayah Birokrasi Bersih dan Melayani' }}
                </div>
                <div class="footer-zi-sub">
                    {{ ($isEn ?? false)
                        ? 'BAPETEN is committed to serving without bribery, illegal levies, and gratification.'
                        : 'BAPETEN berkomitmen melayani tanpa suap, tanpa pungutan liar, dan tanpa gratifikasi.' }}
                </div>
            </div>
        </div>
    </div>

    <div class="footer-main">
        <div class="container footer-grid">
            <div class="footer-col footer-col-info">
                <h3 class="footer-agency-title">{{ ($isEn ?? false) ? 'Nuclear Energy Regulatory Agency (BAPETEN)' : 'Badan Pengawas Tenaga Nuklir' }}</h3>
                <div class="footer-address">
                    Jl. Gajah Mada No. 8, Petojo Utara, Gambir, Jakarta Pusat 10130<br>
                    {{ ($isEn ?? false) ? 'Phone:' : 'Telepon:' }} (021) 6385-4883 / Fax: (021) 6385-4884<br>
                    {{ ($isEn ?? false) ? 'Official Email:' : 'Email Resmi:' }} info@bapeten.go.id
                </div>

                <div class="visitor-stats-row">
                    <div class="visitor-stats-title">{{ ($isEn ?? false) ? 'Visitor Statistics' : 'Statistik Pengunjung' }}</div>
                    <div class="visitor-stats-pill">
                        <div class="v-stat-cell">
                            <span class="v-label">{{ ($isEn ?? false) ? 'Today:' : 'Hari ini:' }}</span>
                            <span class="v-num">{{ $visitorStats['today'] ?? 0 }}</span>
                        </div>
                        <div class="v-stat-cell">
                            <span class="v-label">{{ ($isEn ?? false) ? 'This Month:' : 'Bulan ini:' }}</span>
                            <span class="v-num">{{ $visitorStats['month'] ?? 0 }}</span>
                        </div>
                        <div class="v-stat-cell">
                            <span class="v-label">{{ ($isEn ?? false) ? 'This Week:' : 'Minggu ini:' }}</span>
                            <span class="v-num">{{ $visitorStats['week'] ?? 0 }}</span>
                        </div>
                        <div class="v-stat-cell">
                            <span class="v-label">{{ ($isEn ?? false) ? 'This Year:' : 'Tahun ini:' }}</span>
                            <span class="v-num">{{ $visitorStats['year'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-col footer-col-social">
                <h3>{{ ($isEn ?? false) ? 'BAPETEN Social Media' : 'Media Sosial BAPETEN' }}</h3>
                <div class="social-icons-grid">
                    <a href="https://www.instagram.com/bapeten" target="_blank" rel="noopener" class="social-icon-btn" title="Instagram BAPETEN">
                        <i class="fa fa-instagram"></i>
                    </a>
                    <a href="https://www.facebook.com/bapeten" target="_blank" rel="noopener" class="social-icon-btn" title="Facebook BAPETEN">
                        <i class="fa fa-facebook"></i>
                    </a>
                    <a href="https://www.tiktok.com/@bapeten" target="_blank" rel="noopener" class="social-icon-btn" title="TikTok BAPETEN">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/@BAPETENRI" target="_blank" rel="noopener" class="social-icon-btn" title="YouTube BAPETEN">
                        <i class="fa fa-youtube-play"></i>
                    </a>
                    <a href="https://twitter.com/bapeten" target="_blank" rel="noopener" class="social-icon-btn" title="X / Twitter BAPETEN">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4l11.733 16h4.267l-11.733 -16z"/>
                            <path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <div class="footer-copy">
                <span class="copy-symbol">&copy;</span> {{ ($isEn ?? false) ? 'Nuclear Energy Regulatory Agency (BAPETEN) 2026' : 'Badan Pengawas Tenaga Nuklir 2026' }}
                <span class="footer-pipe">|</span>
                <a href="{{ route('public.home') }}">{{ ($isEn ?? false) ? 'Sitemap' : 'Peta Situs' }}</a>
            </div>
            <div>
                <a href="#top" class="footer-back-top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                    {{ ($isEn ?? false) ? 'Back to top' : 'Kembali ke atas' }} <i class="fa fa-arrow-up"></i>
                </a>
            </div>
        </div>
    </div>
</footer>

