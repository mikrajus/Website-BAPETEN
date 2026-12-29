<div class="emergency-modal-backdrop" id="emergencyModal" onclick="if(event.target===this) closeEmergencyModal()">
    <div class="emergency-modal" role="dialog" aria-modal="true" aria-labelledby="emModalTitle">
        <div class="em-header">
            <div class="em-header-left">
                <div class="em-siren-box">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h2 id="emModalTitle">{{ __('portal.emergency_modal.title') }}</h2>
                    <p>{{ __('portal.emergency_modal.subtitle') }}</p>
                </div>
            </div>
            <button type="button" class="em-close" onclick="closeEmergencyModal()" aria-label="{{ __('portal.emergency_modal.close') }}">&times;</button>
        </div>
        <div class="em-body">
            <p class="em-desc">
                {{ __('portal.emergency_modal.desc') }}
            </p>

            <div class="em-contact-grid">
                <a href="tel:{{ config('portal.emergency.phone_tel') }}" class="em-contact-card">
                    <div class="em-card-icon"><i class="fa fa-phone"></i></div>
                    <div>
                        <div class="em-card-label">{{ __('portal.emergency_modal.hotline_label') }}</div>
                        <div class="em-card-val">{{ config('portal.emergency.phone_display') }}</div>
                    </div>
                </a>
                <a href="{{ config('portal.emergency.whatsapp_url') }}" target="_blank" rel="noopener" class="em-contact-card wa">
                    <div class="em-card-icon"><i class="fa fa-whatsapp"></i></div>
                    <div>
                        <div class="em-card-label">{{ __('portal.emergency_modal.whatsapp_label') }}</div>
                        <div class="em-card-val">{{ config('portal.emergency.phone_display') }}</div>
                    </div>
                </a>
            </div>

            <div class="em-guide-box">
                <h4><i class="fa fa-info-circle em-guide-icon"></i> {{ __('portal.emergency_modal.guide_title') }}</h4>
                <ol>
                    @foreach((array) __('portal.emergency_modal.guide_steps') as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</div>

