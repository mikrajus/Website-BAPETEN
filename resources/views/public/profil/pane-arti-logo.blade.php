{{-- Tab Arti Logo: desain 2 kolom (lambang & kartu makna) tetap seperti sebelumnya, isi ditarik dari route Menu Arti Simbol (#56) --}}
<div class="tab-pane {{ $tab === 'arti-logo' ? 'active' : '' }}" id="pane-arti-logo">
    <div class="content-card logo-outer-card">
        @if (! empty($profilData['arti_logo']['items']))
            <div class="logo-meaning-layout">
                @if (! empty($profilData['arti_logo']['image_url']))
                    <div class="logo-showcase-card">
                        <img src="{{ $profilData['arti_logo']['image_url'] }}" alt="{{ $profilData['arti_logo']['title'] }}" class="logo-showcase-img">
                        <div class="logo-showcase-caption">{{ strtoupper($profilData['arti_logo']['caption'] ?? $profilData['arti_logo']['title']) }}</div>
                    </div>
                @endif

                <div class="logo-meaning-stack">
                    @foreach ($profilData['arti_logo']['items'] as $logo)
                        <div class="logo-meaning-card">
                            <h3 class="logo-meaning-title">{{ $logo['title'] }}</h3>
                            <p class="logo-meaning-desc">{{ $logo['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            @if (! empty($profilData['arti_logo']['title']))
                <h2 class="sejarah-title">{{ $profilData['arti_logo']['title'] }}</h2>
                <div class="tf-divider"></div>
            @endif
            <div class="profil-db-content">
                {!! $profilData['arti_logo']['content_html'] !!}
            </div>
        @endif
    </div>
</div>
