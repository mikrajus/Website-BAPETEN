<div class="pimpinan-modal-backdrop" id="pimpinanModal" onclick="if(event.target===this) closePimpinanModal()" role="dialog" aria-modal="true" aria-labelledby="pimpinanModalName">
    <div class="pimpinan-modal-box">
        <button type="button" class="pimpinan-modal-close" onclick="closePimpinanModal()" aria-label="{{ __('portal.profil.close') }}">&times;</button>

        <div class="pimpinan-modal-layout">
            <div class="pimpinan-modal-photo">
                <img id="pimpinanModalPhoto" src="{{ asset('assets/img/default-pimpinan.svg') }}" alt="">
            </div>

            <div class="pimpinan-modal-body">
                <div class="pimpinan-modal-unit" id="pimpinanModalUnit"></div>
                <h3 class="pimpinan-modal-name" id="pimpinanModalName"></h3>
                <div class="pimpinan-modal-content" id="pimpinanModalContent"></div>
            </div>
        </div>
    </div>
</div>

