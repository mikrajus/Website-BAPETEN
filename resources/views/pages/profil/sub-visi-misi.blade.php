{{-- Sub-tab Visi & Misi: desain kartu navy tetap seperti sebelumnya, isi ditarik dari route Menu Visi & Misi (#53) --}}
<div class="sub-pane {{ $sub === 'visi-misi' ? 'active' : '' }}" id="sub-visi-misi">
    @if (! empty($profilData['visi_misi']['parsed']))
        <div class="vm-navy-card">
            <span class="vm-gold-pill">{{ $profilData['visi_misi']['visi']['badge'] }}</span>
            @if (! empty($profilData['visi_misi']['visi']['statement']))
                <h2 class="vm-visi-quote">{{ $profilData['visi_misi']['visi']['statement'] }}</h2>
            @endif
            @if (! empty($profilData['visi_misi']['visi']['description']))
                <p class="vm-visi-desc">{{ $profilData['visi_misi']['visi']['description'] }}</p>
            @endif
            @if (! empty($profilData['visi_misi']['visi']['source']))
                <div class="vm-visi-divider"></div>
                <div class="vm-visi-source">{{ $profilData['visi_misi']['visi']['source'] }}</div>
            @endif
        </div>

        @if (! empty($profilData['visi_misi']['blocks']))
            <div class="vm-navy-card">
                <span class="vm-gold-pill">{{ $profilData['visi_misi']['strategis_badge'] }}</span>

                @foreach ($profilData['visi_misi']['blocks'] as $block)
                    <div class="vm-block {{ $loop->last ? 'mb-0' : '' }}">
                        @if (! empty($block['title']))
                            <h3 class="vm-block-title">{{ $block['title'] }}</h3>
                        @endif

                        @foreach ($block['nodes'] as $node)
                            @if ($node['type'] === 'p')
                                <p class="vm-block-intro">{{ $node['text'] }}</p>
                            @elseif ($node['type'] === 'highlight')
                                <p class="vm-block-intro" style="font-weight: 700; margin-top: 8px;">{{ $node['text'] }}</p>
                            @elseif ($node['type'] === 'ol')
                                <ol class="vm-ordered-list">
                                    @foreach ($node['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ol>
                            @elseif ($node['type'] === 'ul')
                                <ul class="vm-bullet-list">
                                    @foreach ($node['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
    @else
        <div class="content-card">
            @if (! empty($profilData['visi_misi']['title']))
                <h2 class="sejarah-title">{{ $profilData['visi_misi']['title'] }}</h2>
                <div class="tf-divider"></div>
            @endif
            <div class="profil-db-content">
                {!! $profilData['visi_misi']['content_html'] !!}
            </div>
        </div>
    @endif
</div>
