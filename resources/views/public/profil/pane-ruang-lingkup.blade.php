{{-- Tab Ruang Lingkup: desain kartu tetap seperti sebelumnya, isi ditarik dari route Menu Lingkup Kegiatan (#55) --}}
<div class="tab-pane {{ $tab === 'ruang-lingkup' ? 'active' : '' }}" id="pane-ruang-lingkup">
    <div class="content-card rl-card">
        @if (! empty($profilData['ruang_lingkup']['sections']))
            @foreach ($profilData['ruang_lingkup']['sections'] as $section)
                <section class="rl-section">
                    @if (! empty($section['heading']))
                        <h2 class="rl-heading">{{ $section['heading'] }}</h2>
                    @endif
                    @if (! empty($section['intro']))
                        <p class="rl-intro">{{ $section['intro'] }}</p>
                    @endif

                    @foreach ($section['items'] as $item)
                        <div class="rl-item">
                            <h3 class="rl-subheading">{{ $item['title'] }}</h3>
                            @foreach ($item['paragraphs'] as $paragraph)
                                <p class="rl-paragraph">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    @endforeach
                </section>
            @endforeach
        @else
            @if (! empty($profilData['ruang_lingkup']['title']))
                <h2 class="sejarah-title">{{ $profilData['ruang_lingkup']['title'] }}</h2>
                <div class="tf-divider"></div>
            @endif
            <div class="profil-db-content">
                {!! $profilData['ruang_lingkup']['content_html'] !!}
            </div>
        @endif
    </div>
</div>
