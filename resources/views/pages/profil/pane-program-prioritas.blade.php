{{-- Tab Program Prioritas: 1 Berita (Post) menjadi 1 Poin (I., II., III., ...) di dalam satu kartu utama --}}
<div class="tab-pane {{ $tab === 'program-prioritas' ? 'active' : '' }}" id="pane-program-prioritas">
    @php
        $pp = $profilData['program_prioritas'] ?? [];
        $main = $pp['main'] ?? [];
        $mainStructured = $main['structured'] ?? ['parsed' => false];
        $introParagraphs = $main['intro_paragraphs'] ?? [];
        $points = $pp['points'] ?? ($pp['items'] ?? []);
    @endphp

    <div class="content-card pp-outer-card">
        @if (! empty($points))
            @if (! empty($main['title']))
                <h2 class="pp-main-title">{{ $main['title'] }}</h2>
            @endif

            @if (! empty($introParagraphs))
                <div class="pp-subtitle-group">
                    @foreach ($introParagraphs as $introHtml)
                        <p class="pp-subtitle">{!! $introHtml !!}</p>
                    @endforeach
                </div>
            @endif

            @if (! empty($main['title']) || ! empty($introParagraphs))
                <div class="pp-divider"></div>
            @endif

            @foreach ($points as $point)
                <section class="pp-point-section {{ ! $loop->first ? 'pp-point-section-spaced' : '' }}"
                         id="prioritas-{{ $point['anchor_id'] ?? $point['menu_id'] }}">
                    @if (! empty($point['label']))
                        <h3 class="pp-section-label">{{ $point['label'] }}</h3>
                    @endif

                    @if (! empty($point['intro']))
                        @foreach ($point['intro'] as $pointIntroHtml)
                            <p class="pp-section-intro">{!! $pointIntroHtml !!}</p>
                        @endforeach
                    @endif

                    @if (! empty($point['cards']))
                        @php($cardCount = count($point['cards']))
                        <div class="pp-policy-grid">
                            @foreach ($point['cards'] as $card)
                                @php($isFull = ($cardCount % 2 === 1) && $loop->last)
                                <article class="pp-policy-card {{ $isFull ? 'pp-card-full' : '' }}">
                                    @if (! empty($card['title']))
                                        <h4 class="pp-policy-title">{{ $card['title'] }}</h4>
                                    @endif

                                    @foreach ($card['blocks'] as $block)
                                        @if ($block['type'] === 'p')
                                            <p class="pp-policy-desc">{!! $block['html'] !!}</p>
                                        @elseif ($block['type'] === 'focus')
                                            <div class="pp-focus-item">
                                                <div class="pp-focus-title">{{ $block['title'] }}</div>
                                                @foreach ($block['paragraphs'] as $focusParagraph)
                                                    <p class="pp-focus-desc">{!! $focusParagraph !!}</p>
                                                @endforeach
                                            </div>
                                        @elseif ($block['type'] === 'list')
                                            @if ($block['ordered'])
                                                <ol class="pp-policy-list">
                                                    @foreach ($block['items'] as $listItem)
                                                        <li>{!! $listItem !!}</li>
                                                    @endforeach
                                                </ol>
                                            @else
                                                <ul class="pp-policy-list">
                                                    @foreach ($block['items'] as $listItem)
                                                        <li>{!! $listItem !!}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    @endforeach
                                </article>
                            @endforeach
                        </div>
                    @endif

                    @if (! empty($point['source']))
                        <p class="pp-source-note">{{ $point['source'] }}</p>
                    @endif
                </section>
            @endforeach
        @elseif (! empty($mainStructured['parsed']))
            @include('pages.profil._program-prioritas-structured', [
                'title' => $main['title'] ?? '',
                'structured' => $mainStructured,
            ])
        @elseif (! empty($main['content_html']))
            @if (! empty($main['title']))
                <h2 class="pp-main-title">{{ $main['title'] }}</h2>
                <div class="pp-divider"></div>
            @endif
            <div class="profil-db-content">
                {!! $main['content_html'] !!}
            </div>
        @endif
    </div>
</div>
