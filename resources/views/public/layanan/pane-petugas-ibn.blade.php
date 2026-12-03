{{--
    Menu Tab Layanan Publik: Petugas IBN
    Menampilkan sub-menu dan konten Petugas IBN langsung dari database (Menu #199 & parent = 199 beserta Post terkait).
    Data sumber: $layananData['extra_panes']['petugas-ibn']
--}}
@php
    $petugasIbn = $layananData['extra_panes']['petugas-ibn'] ?? [];
    $subItems = $petugasIbn['sub_items'] ?? [];
    $defaultSub = $petugasIbn['default_sub'] ?? (array_key_first($subItems) ?? '');
    $activePetugasIbnSub = ($tab === 'petugas-ibn' && isset($subItems[$sub])) ? $sub : $defaultSub;
@endphp
<div class="l-pane {{ $tab === 'petugas-ibn' ? 'active' : '' }}" id="lpane-petugas-ibn">
    @if(!empty($subItems))
        <div class="lp-sub-pills">
            @foreach($subItems as $subKey => $item)
                <button type="button"
                        class="lp-sub-pill {{ $activePetugasIbnSub === $subKey ? 'active' : '' }}"
                        data-sub-key="{{ $subKey }}"
                        onclick="switchPetugasIbnSub('{{ $subKey }}', this)">
                    {{ $item['label'] }}
                </button>
            @endforeach
        </div>

        @foreach($subItems as $subKey => $item)
            <div id="petugas-ibn-sub-{{ $subKey }}"
                 class="lp-penunjukan-sub-view {{ $activePetugasIbnSub === $subKey ? '' : 'is-hidden' }}">
                <div class="lp-white-card">
                    <div class="lp-card-head">
                        <div class="lp-card-icon">
                            <i class="fa fa-user-md"></i>
                        </div>
                        <div>
                            <h2 class="lp-card-title">{{ $item['title'] }}</h2>
                            <div class="lp-card-unit">{{ __('portal.layanan.unit_petugas_ibn') }}</div>
                        </div>
                    </div>

                    @if(!empty($item['content_html']))
                        <div class="lp-db-content">
                            {!! $item['content_html'] !!}
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        @include('public.layanan._generic-pane-card', ['paneData' => $petugasIbn])
    @endif
</div>
