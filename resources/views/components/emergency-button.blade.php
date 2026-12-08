<button type="button" {{ $attributes->merge(['class' => 'btn-emergency-header', 'onclick' => 'openEmergencyModal()']) }}>
    <span class="siren-dot">
        <img src="{{ asset('assets/img/kedaruratan-logo.png') }}" alt="{{ __('portal.header.emergency_alt') }}" class="siren-dot-img">
    </span>
    <span class="btn-text">
        <span>{{ __('portal.header.emergency_line1') }}</span>
        <span>{{ __('portal.header.emergency_line2') }}</span>
    </span>
</button>
