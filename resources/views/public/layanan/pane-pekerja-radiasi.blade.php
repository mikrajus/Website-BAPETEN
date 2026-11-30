{{--
    Menu Tab Layanan Publik: Pekerja Radiasi (PPR/PKZR)
    Menampilkan sub-menu dan konten Pekerja Radiasi langsung dari database (Menu #63 & parent = 63 beserta Post terkait).
    Data sumber: $layananData['extra_panes']['pekerja-radiasi']
--}}
@php
    $pekerjaRadiasi = $layananData['extra_panes']['pekerja-radiasi'] ?? [];
    $subItems = $pekerjaRadiasi['sub_items'] ?? [];
    $defaultSub = $pekerjaRadiasi['default_sub'] ?? (array_key_first($subItems) ?? '');
    $activePekerjaSub = ($tab === 'pekerja-radiasi' && isset($subItems[$sub])) ? $sub : $defaultSub;
@endphp
<div class="l-pane {{ $tab === 'pekerja-radiasi' ? 'active' : '' }}" id="lpane-pekerja-radiasi">
    @if(!empty($subItems))
        <div class="lp-sub-pills">
            @foreach($subItems as $subKey => $item)
                <button type="button"
                        class="lp-sub-pill {{ $activePekerjaSub === $subKey ? 'active' : '' }}"
                        data-sub-key="{{ $subKey }}"
                        onclick="switchPekerjaRadiasiSub('{{ $subKey }}', this)">
                    {{ $item['label'] }}
                </button>
            @endforeach
        </div>

        @foreach($subItems as $subKey => $item)
            <div id="pekerja-radiasi-sub-{{ $subKey }}"
                 class="lp-penunjukan-sub-view {{ $activePekerjaSub === $subKey ? '' : 'is-hidden' }}">
                <div class="lp-white-card">
                    <div class="lp-card-head">
                        <div class="lp-card-icon">
                            <i class="fa fa-id-badge"></i>
                        </div>
                        <div>
                            <h2 class="lp-card-title">{{ $item['title'] }}</h2>
                            <div class="lp-card-unit">Sertifikasi Kompetensi Pekerja Radiasi (PPR / PKZR / OR / AR)</div>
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
        @include('public.layanan._generic-pane-card', ['paneData' => $pekerjaRadiasi])
    @endif
</div>
