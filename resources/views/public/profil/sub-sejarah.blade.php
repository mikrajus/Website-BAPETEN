<div class="sub-pane {{ $sub === 'sejarah' ? 'active' : '' }}" id="sub-sejarah">
    <div class="content-card">
        <div class="section-kicker">{{ $profilData['sejarah']['kicker'] }}</div>
        <h2 class="sejarah-title">{{ $profilData['sejarah']['title'] }}</h2>
        <p class="sejarah-intro">{{ $profilData['sejarah']['intro'] }}</p>

        <div class="sejarah-periods">
            @foreach($profilData['sejarah']['periods'] as $period)
                <div class="sejarah-period">
                    <span class="sejarah-period-label">{{ $period['label'] }}</span>
                    @if(!empty($period['heading']))
                        <h3 class="sejarah-period-heading">{{ $period['heading'] }}</h3>
                    @endif
                    <p class="sejarah-period-text">{{ $period['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
