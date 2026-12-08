{{-- Partial dinamis untuk seluruh tab Layanan Publik: 100% menarik sub-menu & konten dari tabel menu & post di database --}}
@php
    $pane = $layananData['extra_panes'][$paneKey] ?? [];
    $subItems = $pane['sub_items'] ?? [];
    $defaultSub = $pane['default_sub'] ?? (array_key_first($subItems) ?? '');
    $activeSub = ($tab === $paneKey && isset($subItems[$sub])) ? $sub : $defaultSub;
    $unitLabel = trim((string) ($pane['title'] ?? ''));
@endphp
<div class="l-pane {{ $tab === $paneKey ? 'active' : '' }}" id="lpane-{{ $paneKey }}">
    @if(!empty($subItems))
        @if(count($subItems) > 1)
            <div class="lp-sub-pills">
                @foreach($subItems as $subKey => $item)
                    <button type="button"
                            class="lp-sub-pill {{ $activeSub === $subKey ? 'active' : '' }}"
                            data-sub-key="{{ $subKey }}"
                            onclick="switchDynamicLayananSub('lpane-{{ $paneKey }}', '{{ $paneKey }}-sub-', '{{ $subKey }}', this)">
                        {{ $item['label'] }}
                    </button>
                @endforeach
            </div>
        @endif

        @foreach($subItems as $subKey => $item)
            <div id="{{ $paneKey }}-sub-{{ $subKey }}"
                 class="lp-penunjukan-sub-view {{ $activeSub === $subKey ? '' : 'is-hidden' }}">
                <div class="lp-white-card">
                    @if(!empty($item['title']) || $unitLabel !== '')
                        <div class="lp-card-head">
                            <div class="lp-card-icon">
                                <i class="fa {{ $icon ?? 'fa-file-text-o' }}"></i>
                            </div>
                            <div>
                                @if(!empty($item['title']))
                                    <h2 class="lp-card-title">{{ $item['title'] }}</h2>
                                @endif
                                @if($unitLabel !== '')
                                    <div class="lp-card-unit">{{ $unitLabel }}</div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(!empty($item['content_html']))
                        <div class="lp-db-content">
                            {!! $item['content_html'] !!}
                        </div>
                    @endif

                    @if(!empty($item['external_url']))
                        <div class="lp-ibn-action-wrap" style="margin-top: 16px;">
                            <a href="{{ $item['external_url'] }}" target="_blank" rel="noopener" class="lp-ibn-balis-btn">
                                <span>{{ $item['label'] ?: __('portal.layanan.open_service_link') }}</span>
                                <i class="fa fa-external-link"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        @include('pages.layanan._generic-pane-card', ['paneData' => $pane])
    @endif
</div>
