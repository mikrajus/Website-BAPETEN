{{--
    Tombol geser (toggle switch) untuk mengubah status aktif/nonaktif.
    Mengirim form PATCH saat sakelar diubah.

    Variabel:
      $route  (wajib) URL aksi toggle.
      $aktif  (wajib) true bila status aktif.
      $title  (opsional) teks tooltip; default otomatis.
      $teks   (opsional) tampilkan label teks di samping sakelar; default true.
--}}
@php
    $aktif = (bool) ($aktif ?? false);
    $title = $title ?? ($aktif ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan');
    $teks = $teks ?? true;
@endphp
<form class="d-ib form-switch-status" action="{{ $route }}" method="POST">
    @csrf
    @method('PATCH')
    <label class="switch" title="{{ $title }}">
        <input type="checkbox" onchange="this.form.submit()" {{ $aktif ? 'checked' : '' }}
            aria-label="{{ $aktif ? 'Status aktif, klik untuk menonaktifkan' : 'Status nonaktif, klik untuk mengaktifkan' }}">
        <span class="switch-slider"></span>
    </label>
    @if ($teks)
        <span class="switch-teks {{ $aktif ? 'aktif' : '' }}">{{ $aktif ? 'Aktif' : 'Nonaktif' }}</span>
    @endif
</form>
