{{-- Notifikasi popup (toast) di pojok kanan atas. Dirender sekali di layout admin, perilaku ditangani oleh admin-core.js. --}}
@php
    $toastBag = $errors ?? null;
    $toastData = [];

    if (session('success')) {
        $toastData[] = ['tipe' => 'success', 'judul' => 'Berhasil', 'ikon' => 'fa-check-circle', 'pesan' => [session('success')]];
    }
    if (session('error')) {
        $toastData[] = ['tipe' => 'danger', 'judul' => 'Gagal', 'ikon' => 'fa-times-circle', 'pesan' => [session('error')]];
    }
    if (session('warning')) {
        $toastData[] = ['tipe' => 'warning', 'judul' => 'Perhatian', 'ikon' => 'fa-exclamation-triangle', 'pesan' => [session('warning')]];
    }
    if (session('info')) {
        $toastData[] = ['tipe' => 'info', 'judul' => 'Informasi', 'ikon' => 'fa-info-circle', 'pesan' => [session('info')]];
    }
    if ($toastBag && $toastBag->any()) {
        $toastData[] = ['tipe' => 'danger', 'judul' => 'Gagal', 'ikon' => 'fa-times-circle', 'pesan' => $toastBag->all()];
    }
@endphp

@if (! empty($toastData))
    <div class="toast-wrap" id="toastWrap" role="region" aria-live="polite" aria-label="Pemberitahuan">
        @foreach ($toastData as $toast)
            <div class="toast toast-{{ $toast['tipe'] }}" role="alert">
                <span class="toast-ico"><i class="fa {{ $toast['ikon'] }}"></i></span>
                <div class="toast-body">
                    <div class="toast-judul">{{ $toast['judul'] }}</div>
                    @foreach ($toast['pesan'] as $baris)
                        <div class="toast-teks">{!! nl2br(e($baris)) !!}</div>
                    @endforeach
                </div>
                <button type="button" class="toast-close" aria-label="Tutup pemberitahuan">&times;</button>
                <span class="toast-bar"></span>
            </div>
        @endforeach
    </div>
@endif
