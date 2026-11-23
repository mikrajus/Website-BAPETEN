{{-- Tab Program Prioritas: murni menampilkan konten dari route yang diinput pada Menu Program Prioritas (#57) dan sub-menunya --}}
<div class="tab-pane {{ $tab === 'program-prioritas' ? 'active' : '' }}" id="pane-program-prioritas">
    @php($pp = $profilData['program_prioritas'])

    @if (! empty($pp['main']['content_html']))
        <div class="content-card pp-outer-card" style="margin-bottom: 20px;">
            @if (! empty($pp['main']['title']))
                <h2 class="sejarah-title">{{ $pp['main']['title'] }}</h2>
                <div class="tf-divider"></div>
            @endif
            <div class="profil-db-content">
                {!! $pp['main']['content_html'] !!}
            </div>
        </div>
    @endif

    @foreach ($pp['items'] as $item)
        <div class="content-card pp-outer-card" id="prioritas-{{ $item['menu_id'] }}" style="margin-bottom: {{ $loop->last ? '0' : '20px' }};">
            @if (! empty($item['title']))
                <h2 class="sejarah-title">{{ $item['title'] }}</h2>
                <div class="tf-divider"></div>
            @endif

            <div class="profil-db-content">
                {!! $item['content_html'] !!}
            </div>
        </div>
    @endforeach
</div>
