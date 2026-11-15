<div class="sub-pane {{ $sub === 'tugas-fungsi' ? 'active' : '' }}" id="sub-tugas-fungsi">
    <div class="content-card">
        <div class="tf-kicker">{{ $profilData['tugas_fungsi']['kicker'] }}</div>
        <h2 class="tf-main-title">{{ $profilData['tugas_fungsi']['title'] }}</h2>
        <div class="tf-divider"></div>

        <div class="tf-section">
            <h3 class="tf-section-heading">Tugas Pokok</h3>
            <p class="tf-paragraph">{{ $profilData['tugas_fungsi']['tugas_pokok'] }}</p>
        </div>

        <div class="tf-section">
            <h3 class="tf-section-heading">Fungsi</h3>
            <p class="tf-list-intro">{{ $profilData['tugas_fungsi']['fungsi_intro'] }}</p>
            <ol class="tf-ordered-list">
                @foreach($profilData['tugas_fungsi']['fungsi_items'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
        </div>

        <div class="tf-section">
            <h3 class="tf-section-heading">Wewenang</h3>
            <p class="tf-list-intro">{{ $profilData['tugas_fungsi']['wewenang_intro'] }}</p>
            <ol class="tf-ordered-list">
                @foreach($profilData['tugas_fungsi']['wewenang_items'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ol>
        </div>

        <div class="tf-section mb-0">
            <h3 class="tf-section-heading">Dasar Hukum</h3>
            <ul class="tf-bullet-list">
                @foreach($profilData['tugas_fungsi']['dasar_hukum'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

