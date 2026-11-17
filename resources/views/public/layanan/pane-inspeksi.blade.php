{{--
    Menu Tab Layanan Publik: Inspeksi (FRZR & IBN)
    Menampilkan navigasi sub-pill untuk berpindah antara:
    1. Fasilitas Radiasi dan Zat Radioaktif (FRZR) -> public.layanan.sub-inspeksi-frzr
    2. Instalasi dan Bahan Nuklir (IBN)            -> public.layanan.sub-inspeksi-ibn
--}}
<div class="l-pane {{ $tab === 'inspeksi' ? 'active' : '' }}" id="lpane-inspeksi">
    <div class="lp-sub-pills">
        <button type="button"
                class="lp-sub-pill {{ $sub !== 'ibn' ? 'active' : '' }}"
                onclick="switchInspeksiSub('frzr', this)">
            Fasilitas Radiasi dan Zat Radioaktif (FRZR)
        </button>
        <button type="button"
                class="lp-sub-pill {{ $sub === 'ibn' ? 'active' : '' }}"
                onclick="switchInspeksiSub('ibn', this)">
            Instalasi dan Bahan Nuklir (IBN)
        </button>
    </div>

    <div class="lp-white-card lp-inspeksi-outer-card">
        @include('public.layanan.sub-inspeksi-frzr')
        @include('public.layanan.sub-inspeksi-ibn')
    </div>
</div>

