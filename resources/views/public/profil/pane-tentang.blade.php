{{--
    Menu Tab Profil: Tentang BAPETEN
    Menampilkan pill sub-tab (Sejarah, Visi Misi, Tugas dan Fungsi)
    serta meng-include masing-masing file sub-menu secara terpisah.
--}}
<div class="tab-pane {{ $tab === 'tentang' ? 'active' : '' }}" id="pane-tentang">
    <div class="subnav-pill-group">
        @foreach($profilData['sub_tabs'] as $subKey => $subLabel)
            <button type="button" class="subnav-btn {{ $sub === $subKey ? 'active' : '' }}" onclick="switchSubTab('{{ $subKey }}', this)">
                {{ $subLabel }}
            </button>
        @endforeach
    </div>

    @include('public.profil.sub-sejarah')
    @include('public.profil.sub-visi-misi')
    @include('public.profil.sub-tugas-fungsi')
</div>
