{{--
    Menu Tab Layanan Publik: Sertifikasi (Penguji & Ahli)
    Menampilkan informasi Sertifikasi Zat Radioaktif, Bungkusan, dan Peralatan Radiasi.
    Data sumber: $layananData['extra_panes']['sertifikasi']
--}}
<div class="l-pane {{ $tab === 'sertifikasi' ? 'active' : '' }}" id="lpane-sertifikasi">
    @include('public.layanan._generic-pane-card', ['paneData' => $layananData['extra_panes']['sertifikasi']])
</div>

