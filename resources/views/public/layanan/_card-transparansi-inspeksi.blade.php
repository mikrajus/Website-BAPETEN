{{--
    Komponen Kartu Sidebar Bersama: Transparansi Hasil Inspeksi
    Digunakan pada sub-tab Inspeksi FRZR dan Inspeksi IBN agar tidak ada duplikasi markup.
    Data sumber: $layananData['inspeksi']['transparansi']
--}}
<aside class="lp-right-col">
    <div class="lp-balis-card lp-inspeksi-transparansi-card">
        <h3 class="lp-inspeksi-transparansi-title">{{ $layananData['inspeksi']['transparansi']['title'] }}</h3>
        <p class="lp-inspeksi-transparansi-desc">{{ $layananData['inspeksi']['transparansi']['desc'] }}</p>
        <div class="lp-balis-action">
            <a href="{{ $layananData['inspeksi']['transparansi']['btn_url'] }}" target="_blank" rel="noopener" class="lp-balis-btn">
                <span>{{ $layananData['inspeksi']['transparansi']['btn_label'] }}</span>
                <i class="fa fa-external-link"></i>
            </a>
        </div>
    </div>
</aside>

