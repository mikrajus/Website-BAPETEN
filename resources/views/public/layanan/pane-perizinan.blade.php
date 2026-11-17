{{--
    Menu Tab Layanan Publik: Perizinan (FRZR & IBN)
    Menampilkan navigasi sub-pill untuk berpindah antara:
    1. Fasilitas Radiasi dan Zat Radioaktif (FRZR) -> public.layanan.sub-perizinan-frzr
    2. Instalasi dan Bahan Nuklir (IBN)            -> public.layanan.sub-perizinan-ibn
--}}
<div class="l-pane {{ $tab === 'perizinan' ? 'active' : '' }}" id="lpane-perizinan">
    <div class="lp-sub-pills">
        <button type="button"
                class="lp-sub-pill {{ $sub !== 'ibn' ? 'active' : '' }}"
                onclick="switchPerizinanSub('frzr', this)">
            Fasilitas Radiasi dan Zat Radioaktif (FRZR)
        </button>
        <button type="button"
                class="lp-sub-pill {{ $sub === 'ibn' ? 'active' : '' }}"
                onclick="switchPerizinanSub('ibn', this)">
            Instalasi dan Bahan Nuklir (IBN)
        </button>
    </div>

    @include('public.layanan.sub-perizinan-frzr')
    @include('public.layanan.sub-perizinan-ibn')
</div>

