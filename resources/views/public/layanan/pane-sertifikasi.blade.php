{{--
    Menu Tab Layanan Publik: Sertifikasi (Penguji & Ahli)
    Menampilkan sub-menu dan konten Sertifikasi langsung dari database (Menu #201 & parent = 201 beserta Post terkait).
    Data sumber: $layananData['extra_panes']['sertifikasi']
--}}
@php
    $sertifikasi = $layananData['extra_panes']['sertifikasi'] ?? [];
    $subItems = $sertifikasi['sub_items'] ?? [];
    $defaultSub = $sertifikasi['default_sub'] ?? (array_key_first($subItems) ?? '');
    $activeSertifikasiSub = ($tab === 'sertifikasi' && isset($subItems[$sub])) ? $sub : $defaultSub;
@endphp
<div class="l-pane {{ $tab === 'sertifikasi' ? 'active' : '' }}" id="lpane-sertifikasi">
    @if(!empty($subItems))
        <div class="lp-sub-pills">
            @foreach($subItems as $subKey => $item)
                <button type="button"
                        class="lp-sub-pill {{ $activeSertifikasiSub === $subKey ? 'active' : '' }}"
                        data-sub-key="{{ $subKey }}"
                        onclick="switchSertifikasiSub('{{ $subKey }}', this)">
                    {{ $item['label'] }}
                </button>
            @endforeach
        </div>

        @foreach($subItems as $subKey => $item)
            <div id="sertifikasi-sub-{{ $subKey }}"
                 class="lp-penunjukan-sub-view {{ $activeSertifikasiSub === $subKey ? '' : 'is-hidden' }}">
                <div class="lp-white-card">
                    <div class="lp-card-head">
                        <div class="lp-card-icon">
                            <i class="fa fa-check-square-o"></i>
                        </div>
                        <div>
                            <h2 class="lp-card-title">{{ $item['title'] }}</h2>
                            <div class="lp-card-unit">Sertifikasi Penguji Berkualifikasi &amp; Tenaga Ahli</div>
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
        @include('public.layanan._generic-pane-card', ['paneData' => $sertifikasi])
    @endif
</div>
