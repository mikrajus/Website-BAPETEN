{{--
    Menu Tab Layanan Publik: Petugas IBN
    Menampilkan informasi Sertifikasi Petugas Instalasi dan Bahan Nuklir (Operator & Supervisor Reaktor).
    Data sumber: $layananData['extra_panes']['petugas-ibn']
--}}
<div class="l-pane {{ $tab === 'petugas-ibn' ? 'active' : '' }}" id="lpane-petugas-ibn">
    @include('public.layanan._generic-pane-card', ['paneData' => $layananData['extra_panes']['petugas-ibn']])
</div>

