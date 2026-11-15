<div class="pimpinan-konten-source is-hidden">
    @if($pejabat?->konten)
        {!! $pejabat->konten !!}
    @elseif($pejabat?->deskripsi)
        <p>{{ $pejabat->deskripsi }}</p>
    @elseif($pejabat)
        <p>Profil lengkap pimpinan belum tersedia.</p>
    @else
        @if($unit?->tugas)
            <p>{{ $unit->tugas }}</p>
        @endif
        <p>Data profil pejabat untuk unit kerja ini belum tersedia.</p>
    @endif
</div>

