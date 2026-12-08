{{-- Sub-tab Tugas dan Fungsi: desain kartu tetap seperti sebelumnya, isi ditarik dari route Menu Tusi (#52) --}}
<div class="sub-pane {{ $sub === 'tugas-fungsi' ? 'active' : '' }}" id="sub-tugas-fungsi">
    <div class="content-card">
        @if (! empty($profilData['tugas_fungsi']['title']))
            <h2 class="tf-main-title">{{ $profilData['tugas_fungsi']['title'] }}</h2>
            <div class="tf-divider"></div>
        @endif

        @if (! empty($profilData['tugas_fungsi']['parsed']))
            @if (! empty($profilData['tugas_fungsi']['intro']))
                <div class="tf-section">
                    <p class="tf-paragraph">{{ $profilData['tugas_fungsi']['intro'] }}</p>
                </div>
            @endif

            @foreach ($profilData['tugas_fungsi']['sections'] as $sec)
                <div class="tf-section {{ $loop->last && empty($profilData['tugas_fungsi']['sumber']) ? 'mb-0' : '' }}">
                    @if (! empty($sec['title']))
                        <h3 class="tf-section-heading">{{ $sec['title'] }}</h3>
                    @endif

                    @foreach ($sec['nodes'] as $node)
                        @if ($node['type'] === 'p')
                            <p class="tf-paragraph">{{ $node['text'] }}</p>
                        @elseif ($node['type'] === 'subheading')
                            <p class="tf-paragraph" style="font-weight: 700; margin-top: 8px;">{{ $node['text'] }}</p>
                        @elseif ($node['type'] === 'ol' || $node['type'] === 'ul')
                            @php($listTag = $node['type'] === 'ul' ? 'ul' : 'ol')
                            @php($listClass = $node['type'] === 'ul' ? 'tf-bullet-list' : 'tf-ordered-list')
                            <{{ $listTag }} class="{{ $listClass }}">
                                @foreach ($node['items'] as $item)
                                    <li>
                                        {{ $item['text'] }}
                                        @if (! empty($item['sub_lists']))
                                            @foreach ($item['sub_lists'] as $subList)
                                                @php($subTag = $subList['type'] === 'ul' ? 'ul' : 'ol')
                                                @php($subClass = $subList['type'] === 'ul' ? 'tf-bullet-list' : 'tf-ordered-list')
                                                <{{ $subTag }} class="{{ $subClass }}" style="margin-top: 4px;">
                                                    @foreach ($subList['items'] as $subItem)
                                                        <li>{{ $subItem['text'] }}</li>
                                                    @endforeach
                                                </{{ $subTag }}>
                                            @endforeach
                                        @endif
                                    </li>
                                @endforeach
                            </{{ $listTag }}>
                        @endif
                    @endforeach
                </div>
            @endforeach

            @if (! empty($profilData['tugas_fungsi']['sumber']))
                <div class="tf-section mb-0">
                    <h3 class="tf-section-heading">{{ __('portal.profil.source_heading') }}</h3>
                    <p class="tf-paragraph">{{ $profilData['tugas_fungsi']['sumber'] }}</p>
                </div>
            @endif
        @else
            <div class="profil-db-content">
                {!! $profilData['tugas_fungsi']['content_html'] !!}
            </div>
        @endif
    </div>
</div>
