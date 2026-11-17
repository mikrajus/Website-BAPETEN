{{--
    Menu Tab Layanan Publik: Pekerja Radiasi (PPR/PKZR)
    Menampilkan informasi Sertifikasi Kompetensi Pekerja Radiasi (SIB PPR Medik & Industri).
    Data sumber: $layananData['extra_panes']['pekerja-radiasi']
--}}
<div class="l-pane {{ $tab === 'pekerja-radiasi' ? 'active' : '' }}" id="lpane-pekerja-radiasi">
    @include('public.layanan._generic-pane-card', ['paneData' => $layananData['extra_panes']['pekerja-radiasi']])
</div>

