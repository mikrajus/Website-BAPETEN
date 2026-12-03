@if (! empty($title))
    <h2 class="pp-main-title">{{ $title }}</h2>
@endif

@if (! empty($structured['intro']))
    <div class="pp-subtitle-group">
        @foreach ($structured['intro'] as $introHtml)
            <p class="pp-subtitle">{!! $introHtml !!}</p>
        @endforeach
    </div>
@endif

@if (! empty($title) || ! empty($structured['intro']))
    <div class="pp-divider"></div>
@endif

@foreach ($structured['sections'] as $section)
    @if (! empty($section['label']))
        <h3 class="pp-section-label {{ ! $loop->first ? 'pp-section-label-spaced' : '' }}">{{ $section['label'] }}</h3>
    @endif

    @if (! empty($section['intro']))
        @foreach ($section['intro'] as $sectionIntroHtml)
            <p class="pp-section-intro">{!! $sectionIntroHtml !!}</p>
        @endforeach
    @endif

    @if (! empty($section['cards']))
        @php($cardCount = count($section['cards']))
        <div class="pp-policy-grid">
            @foreach ($section['cards'] as $card)
                @php($isFull = ($cardCount % 2 === 1) && $loop->last)
                <article class="pp-policy-card {{ $isFull ? 'pp-card-full' : '' }}">
                    <h4 class="pp-policy-title">{{ $card['title'] }}</h4>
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
@endforeach

@if (! empty($structured['source']))
    <p class="pp-source-note">{{ $structured['source'] }}</p>
@endif
