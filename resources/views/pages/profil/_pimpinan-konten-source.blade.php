<div class="pimpinan-konten-source is-hidden">
    @if($pejabat?->konten)
        {!! $pejabat->konten !!}
    @elseif($pejabat?->deskripsi)
        <p>{{ $pejabat->deskripsi }}</p>
    @elseif($pejabat)
        <p>{{ __('portal.profil.profile_unavailable') }}</p>
    @else
        @if($unit?->tugas)
            <p>{{ $unit->tugas }}</p>
        @endif
        <p>{{ __('portal.profil.unit_profile_unavailable') }}</p>
    @endif
</div>

