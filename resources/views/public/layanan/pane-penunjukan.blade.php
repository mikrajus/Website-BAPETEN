{{--
    Menu Tab Layanan Publik: Penunjukan Sertifikasi (LUK/LP)
    Menampilkan sub-menu dan konten Penunjukan Sertifikasi langsung dari database (Menu #62 & parent = 62 beserta Post terkait).
    Data sumber: $layananData['extra_panes']['penunjukan']
--}}
@php
    $penunjukan = $layananData['extra_panes']['penunjukan'] ?? [];
    $subItems = $penunjukan['sub_items'] ?? [];
    $defaultSub = $penunjukan['default_sub'] ?? (array_key_first($subItems) ?? '');
    $activePenunjukanSub = ($tab === 'penunjukan' && isset($subItems[$sub])) ? $sub : $defaultSub;
@endphp
<div class="l-pane {{ $tab === 'penunjukan' ? 'active' : '' }}" id="lpane-penunjukan">
    @if(!empty($subItems))
        <div class="lp-sub-pills">
            @foreach($subItems as $subKey => $item)
                <button type="button"
                        class="lp-sub-pill {{ $activePenunjukanSub === $subKey ? 'active' : '' }}"
                        data-sub-key="{{ $subKey }}"
                        onclick="switchPenunjukanSub('{{ $subKey }}', this)">
                    {{ $item['label'] }}
                </button>
            @endforeach
        </div>

        @foreach($subItems as $subKey => $item)
            <div id="penunjukan-sub-{{ $subKey }}"
                 class="lp-penunjukan-sub-view {{ $activePenunjukanSub === $subKey ? '' : 'is-hidden' }}">
                <div class="lp-white-card">
                    <div class="lp-card-head">
                        <div class="lp-card-icon">
                            <i class="fa fa-certificate"></i>
                        </div>
                        <div>
                            <h2 class="lp-card-title">{{ $item['title'] }}</h2>
                            <div class="lp-card-unit">Penunjukan Sertifikasi &amp; Laboratorium Ketenaganukliran</div>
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
        @include('public.layanan._generic-pane-card', ['paneData' => $penunjukan])
    @endif
</div>
