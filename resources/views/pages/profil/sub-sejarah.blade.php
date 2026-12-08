{{-- Sub-tab Sejarah: desain timeline tetap seperti sebelumnya, isi ditarik dari route Menu Sejarah (#51) --}}
<div class="sub-pane {{ $sub === 'sejarah' ? 'active' : '' }}" id="sub-sejarah">
    <div class="content-card">
        @if (! empty($profilData['sejarah']['title']) || ! empty($profilData['sejarah']['content_html']))
            <p class="section-kicker">{{ __('portal.profil.sejarah_kicker') }}</p>
            <h2 class="sejarah-title">{{ $profilData['sejarah']['title'] }}</h2>
        @endif
        @if (! empty($profilData['sejarah']['intro']))
            <p class="sejarah-intro">{{ $profilData['sejarah']['intro'] }}</p>
        @endif

        @if (! empty($profilData['sejarah']['periods']))
            <div class="sejarah-periods" style="margin-top: 16px;">
                @foreach ($profilData['sejarah']['periods'] as $period)
                    <div class="sejarah-period">
                        <span class="sejarah-period-label">{{ $period['label'] }}</span>
                        @if (! empty($period['heading']))
                            <h3 class="sejarah-period-heading">{{ $period['heading'] }}</h3>
                        @endif
                        <p class="sejarah-period-text">{{ $period['text'] }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="profil-db-content">
                {!! $profilData['sejarah']['content_html'] !!}
            </div>
        @endif
    </div>
</div>
