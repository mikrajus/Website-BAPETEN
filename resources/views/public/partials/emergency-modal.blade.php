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
                    ? '24-Hour Hotline BAPETEN:'
                    : 'Saluran Siaga Respons Cepat BAPETEN:' }} 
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
                <h4><i class="fa fa-info-circle em-guide-icon"></i> {{ ($isEn ?? false) ? 'What to do if you find a suspicious object or source?' : 'Yang harus dilakukan jika menemukan benda atau sumber mencurigakan' }}</h4>
                @if($isEn ?? false)
                    <ol>
                        <li>Immediately move away from suspicious objects or sources.</li>
                        <li>Do not touch suspicious objects or sourcesl.</li>
                        <li>Restrict access around suspicious objects or sources.</li>
                        <li>Report to the BAPETEN Hotline by stating the location or coordinates.</li>
                    </ol>
                @else
                    <ol>
                        <li>Segera menjauh dari benda atau sumber mencurigakan.</li>
                        <li>Jangan sentuh benda atau sumber mencurigakan.</li>
                        <li>Batasi akses di sekitar benda atau sumber mencurigakan.</li>
                        <li>Laporkan ke Hotline BAPETEN dengan menyebutkan lokasi atau titik koordinat.</li>
                    </ol>
                @endif
            </div>
        </div>
    </div>
</div>

