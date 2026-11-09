<div class="emergency-modal-backdrop" id="emergencyModal" onclick="if(event.target===this) closeEmergencyModal()">
    <div class="emergency-modal" role="dialog" aria-modal="true" aria-labelledby="emModalTitle">
        <div class="em-header">
            <div class="em-header-left">
                <div class="em-siren-box">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h2 id="emModalTitle">{{ ($isEn ?? false) ? 'National Nuclear Emergency Response Center' : 'Pusat Tanggap Darurat Nuklir Nasional' }}</h2>
                    <p>{{ ($isEn ?? false) ? 'Radiation & Nuclear Material Incident Reporting Service (BAPETEN)' : 'Layanan Pelaporan Insiden Radiasi & Bahan Nuklir (BAPETEN)' }}</p>
                </div>
            </div>
            <button type="button" class="em-close" onclick="closeEmergencyModal()" aria-label="Close">&times;</button>
        </div>
        <div class="em-body">
            <p class="em-desc">
                {{ ($isEn ?? false)
                    ? 'If you find a suspicious object bearing a radiation symbol, experience a radioactive material transport accident, or detect a radiation leak at a medical/industrial facility, immediately contact our emergency response team:'
                    : 'Jika Anda menemukan benda mencurigakan dengan simbol radiasi, mengalami kecelakaan transportasi bahan radioaktif, atau mendeteksi kebocoran radiasi di fasilitas medis/industri, segera hubungi tim tanggap darurat kami:' }}
            </p>

            <div class="em-contact-grid">
                <a href="tel:08111045200" class="em-contact-card">
                    <div class="em-card-icon"><i class="fa fa-phone"></i></div>
                    <div>
                        <div class="em-card-label">{{ ($isEn ?? false) ? '24-HOUR HOTLINE (TOLL FREE)' : 'HOTLINE 24 JAM (BEBAS PULSA)' }}</div>
                        <div class="em-card-val">0811-1045-200</div>
                    </div>
                </a>
                <a href="https://wa.me/628111045200" target="_blank" rel="noopener" class="em-contact-card wa">
                    <div class="em-card-icon"><i class="fa fa-whatsapp"></i></div>
                    <div>
                        <div class="em-card-label">{{ ($isEn ?? false) ? 'WHATSAPP (PHOTO/VIDEO)' : 'WHATSAPP (FOTO/VIDEO)' }}</div>
                        <div class="em-card-val">{{ ($isEn ?? false) ? 'Chat Emergency Team' : 'Chat Tim Tanggap' }}</div>
                    </div>
                </a>
            </div>

            <div class="em-guide-box">
                <h4><i class="fa fa-info-circle" style="color:#f59e0b;"></i> {{ ($isEn ?? false) ? 'What should you do when finding an orphan radioactive source?' : 'Apa yang harus dilakukan saat menemukan sumber radioaktif tak bertuan?' }}</h4>
                @if($isEn ?? false)
                    <ol>
                        <li><strong>Stay Away:</strong> Immediately move at least 30–50 meters away from the suspicious object.</li>
                        <li><strong>Do Not Touch:</strong> Never hold, open, or move any cylinder/container bearing a radiation trefoil symbol.</li>
                        <li><strong>Restrict Access:</strong> Place a simple warning marker so nearby residents do not approach.</li>
                        <li><strong>Report Location:</strong> Contact the hotline above and share the coordinates and description of the object.</li>
                    </ol>
                @else
                    <ol>
                        <li><strong>Jauhi Sumber:</strong> Segera menjauh minimal radius 30-50 meter dari objek mencurigakan.</li>
                        <li><strong>Jangan Disentuh:</strong> Jangan pernah memegang, membuka, atau memindahkan tabung/wadah berlogo radiasi (baling-baling tiga daun).</li>
                        <li><strong>Batasi Akses:</strong> Beri tanda peringatan sederhana agar warga sekitar tidak mendekat.</li>
                        <li><strong>Laporkan Lokasi:</strong> Hubungi nomor di atas dan berikan titik koordinat (Share Location) serta ciri-ciri benda tersebut.</li>
                    </ol>
                @endif
            </div>
        </div>
        <div class="em-footer">
            {{ ($isEn ?? false) ? 'Official Email: kotaksaran@bapeten.go.id | Emergency Radio Frequency: 145.500 MHz' : 'Email Resmi: kotaksaran@bapeten.go.id | Frekuensi Radio Darurat: 145.500 MHz' }}
        </div>
    </div>
</div>

