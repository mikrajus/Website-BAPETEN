<div class="pimpinan-konten-source is-hidden">
    @if(!empty($pejabat?->konten))
        {!! \App\Support\Html::clean((string) $pejabat->konten) !!}
    @elseif(!empty($pejabat?->tugas))
        <p>{{ $pejabat->tugas }}</p>
    @elseif($pejabat)
        <p>{{ __('portal.profil.profile_unavailable') }}</p>
    @else
        @if(!empty($unit?->tugas))
            <p>{{ $unit->tugas }}</p>
        @endif
        <p>{{ __('portal.profil.unit_profile_unavailable') }}</p>
    @endif
</div>
