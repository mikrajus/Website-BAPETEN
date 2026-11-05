{{--
    Kerangka halaman Kontrol Panel: judul + keterangan singkat + keadaan kosong.
    Dipakai keempat submenu sampai pembacaan data dari database dipasang.
--}}
<div class="callout callout-info">
    <h4><i class="fa {{ $ikon }}"></i> {{ $judul }}</h4>
    <p class="mb-0">{{ $keterangan }}</p>
</div>

<div class="box box-primary">
    <div class="box-body">
        <div class="empty">
            <div class="empty-ico"><i class="fa {{ $ikon }}"></i></div>
            <p>Belum ada data</p>
            <span>Halaman ini masih kerangka; datanya akan diambil dari database pada tahap berikutnya.</span>
        </div>
    </div>
</div>
