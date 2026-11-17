{{--
    Menu Tab Layanan Publik: Penunjukan Sertifikasi (LUK/LP)
    Menampilkan informasi Penunjukan Lembaga Uji Kesesuaian (LUK) & Laboratorium Dosimetri/Kalibrasi.
    Data sumber: $layananData['extra_panes']['penunjukan']
--}}
<div class="l-pane {{ $tab === 'penunjukan' ? 'active' : '' }}" id="lpane-penunjukan">
    @include('public.layanan._generic-pane-card', ['paneData' => $layananData['extra_panes']['penunjukan']])
</div>

