{{-- Tab Program Prioritas: murni menarik konten dari Menu Program Prioritas (#57) dan sub-menunya, mendukung format H1 (section) -> H2 (judul kartu) -> P (isi kartu) --}}
<div class="tab-pane {{ $tab === 'program-prioritas' ? 'active' : '' }}" id="pane-program-prioritas">
    @php
        $pp = $profilData['program_prioritas'];
        $main = $pp['main'];
        $mainStructured = $main['structured'] ?? ['parsed' => false];
        $items = $pp['items'] ?? [];
        $structuredItems = array_values(array_filter($items, fn (array $item): bool => ! empty($item['structured']['parsed'])));
        $legacyItems = array_values(array_filter($items, fn (array $item): bool => empty($item['structured']['parsed'])));
        $hasMainContent = ! empty($main['content_html']);
    @endphp

    @if (! empty($mainStructured['parsed']))
        <div class="content-card pp-outer-card" @if (! empty($structuredItems)) style="margin-bottom: 20px;" @endif>
            @include('public.profil._program-prioritas-structured', [
                'title' => $main['title'] ?? '',
                'structured' => $mainStructured,
            ])

            @if (! empty($legacyItems))
                @php($legacyCount = count($legacyItems))
                <div class="pp-policy-grid pp-policy-grid-spaced">
                    @foreach ($legacyItems as $item)
                        @php($isFull = ($legacyCount % 2 === 1) && $loop->last)
                        <article class="pp-policy-card {{ $isFull ? 'pp-card-full' : '' }}" id="prioritas-{{ $item['menu_id'] }}">
                            <h4 class="pp-policy-title">{{ $item['title'] }}</h4>
                            @foreach ($item['summary_paragraphs'] as $paragraph)
                                <p class="pp-policy-desc">{{ $paragraph }}</p>
                            @endforeach
                            @if (! empty($item['detail_url']))
                                <a href="{{ $item['detail_url'] }}" class="pp-card-more">{{ __('portal.home.strategic.read_more') }} &rarr;</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    @elseif ($hasMainContent)
        <div class="content-card pp-outer-card" @if (! empty($structuredItems)) style="margin-bottom: 20px;" @endif>
            @if (! empty($main['title']))
                <h2 class="pp-main-title">{{ $main['title'] }}</h2>
                <div class="pp-divider"></div>
            @endif
            <div class="profil-db-content">
                {!! $main['content_html'] !!}
            </div>

            @if (! empty($legacyItems))
                @php($legacyCount = count($legacyItems))
                <div class="pp-policy-grid pp-policy-grid-spaced">
                    @foreach ($legacyItems as $item)
                        @php($isFull = ($legacyCount % 2 === 1) && $loop->last)
                        <article class="pp-policy-card {{ $isFull ? 'pp-card-full' : '' }}" id="prioritas-{{ $item['menu_id'] }}">
                            <h4 class="pp-policy-title">{{ $item['title'] }}</h4>
                            @foreach ($item['summary_paragraphs'] as $paragraph)
                                <p class="pp-policy-desc">{{ $paragraph }}</p>
                            @endforeach
                            @if (! empty($item['detail_url']))
                                <a href="{{ $item['detail_url'] }}" class="pp-card-more">{{ __('portal.home.strategic.read_more') }} &rarr;</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    @elseif (! empty($legacyItems))
        <div class="content-card pp-outer-card" @if (! empty($structuredItems)) style="margin-bottom: 20px;" @endif>
            @if (! empty($main['title']))
                <h2 class="pp-main-title">{{ $main['title'] }}</h2>
                <div class="pp-divider"></div>
            @endif

            @php($legacyCount = count($legacyItems))
            <div class="pp-policy-grid">
                @foreach ($legacyItems as $item)
                    @php($isFull = ($legacyCount % 2 === 1) && $loop->last)
                    <article class="pp-policy-card {{ $isFull ? 'pp-card-full' : '' }}" id="prioritas-{{ $item['menu_id'] }}">
                        <h3 class="pp-policy-title">{{ $item['title'] }}</h3>
                        @foreach ($item['summary_paragraphs'] as $paragraph)
                            <p class="pp-policy-desc">{{ $paragraph }}</p>
                        @endforeach
                        @if (! empty($item['detail_url']))
                            <a href="{{ $item['detail_url'] }}" class="pp-card-more">{{ __('portal.home.strategic.read_more') }} &rarr;</a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    @elseif (empty($structuredItems))
        <div class="content-card pp-outer-card"></div>
    @endif

    @foreach ($structuredItems as $item)
        <div class="content-card pp-outer-card" id="prioritas-{{ $item['menu_id'] }}" @if (! $loop->last) style="margin-bottom: 20px;" @endif>
            @include('public.profil._program-prioritas-structured', [
                'title' => $item['title'] ?? '',
                'structured' => $item['structured'],
            ])
        </div>
    @endforeach
</div>
