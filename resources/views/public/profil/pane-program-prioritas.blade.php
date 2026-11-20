{{--
    Menu Tab Profil: Program Prioritas
    Menampilkan daftar Program Prioritas BAPETEN yang ditarik langsung dari tabel `post` dan `menu`
    (menu_id = 57 beserta sub-menu parent = 57: Program Prioritas 1, 2, 3, dst.).
--}}
<div class="tab-pane {{ $tab === 'program-prioritas' ? 'active' : '' }}" id="pane-program-prioritas">
    @php($pp = $profilData['program_prioritas'])

    @if (! empty($pp['main']['content_html']))
        <div class="content-card pp-outer-card" style="margin-bottom: 20px;">
            <div class="section-kicker">Agenda Strategis</div>
            <h2 class="sejarah-title">{{ $pp['main']['title'] }}</h2>
            <div class="tf-divider"></div>
            <div class="profil-db-content">
                {!! $pp['main']['content_html'] !!}
            </div>
        </div>
    @endif

    @foreach ($pp['items'] as $idx => $item)
        <div class="content-card pp-outer-card" id="prioritas-{{ $item['menu_id'] }}" style="margin-bottom: {{ $loop->last ? '0' : '20px' }};">
            <div class="section-kicker">{{ $item['short_label'] ?? ('Program Prioritas ' . ($idx + 1)) }}</div>
            <h2 class="sejarah-title">{{ $item['title'] }}</h2>
            <div class="tf-divider"></div>

            <div class="profil-db-content">
                {!! $item['content_html'] !!}
            </div>
        </div>
    @endforeach
</div>
