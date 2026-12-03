@php
    $isEnOnlyPost = isset($post) && (string) ($post->bahasa ?? '') === '2';

    $judulId = old('judul', $isEnOnlyPost ? '' : ($post->judul ?? ''));
    $abstrakId = old('abstrak', $isEnOnlyPost ? '' : ($post->abstrak ?? ''));
    $kontenId = old('konten', $isEnOnlyPost ? '' : ($post->konten ?? ''));

    $judulEn = old('judul_en', $isEnOnlyPost ? ($post->judul_en ?: ($post->judul ?? '')) : ($post->judul_en ?? ''));
    $abstrakEn = old('abstrak_en', $isEnOnlyPost ? ($post->abstrak_en ?: ($post->abstrak ?? '')) : ($post->abstrak_en ?? ''));
    $kontenEn = old('konten_en', $isEnOnlyPost ? ($post->konten_en ?: ($post->konten ?? '')) : ($post->konten_en ?? ''));

    $initialBahasa = (string) old('bahasa', isset($post) ? (string) ($post->bahasa ?: '1') : '1');
    if (! in_array($initialBahasa, ['1', '2'], true)) {
        $initialBahasa = '1';
    }
@endphp

<div class="bilingual-fields" data-bilingual-panel>
    <div class="bilingual-pane {{ $initialBahasa === '1' ? 'active' : '' }}" data-bilingual-pane="1" @if ($initialBahasa !== '1') hidden @endif>
        <div class="form-group required">
            <label class="control-label" for="judul">Judul Berita (Indonesia)</label>
            <input type="text" id="judul" name="judul" class="form-control" maxlength="255"
                   value="{{ $judulId }}"
                   placeholder="Contoh: BAPETEN Gelar Sosialisasi Pengawasan PLTN di Jakarta">
        </div>

        @include('admin.posts._editor', [
            'for' => 'abstrak',
            'label' => 'Abstrak / Ringkasan (Indonesia)',
            'jenis' => 'abstrak',
            'value' => $abstrakId,
            'hint' => '',
        ])

        @include('admin.posts._editor', [
            'for' => 'konten',
            'label' => 'Isi / Konten Berita (Indonesia)',
            'jenis' => 'konten',
            'value' => $kontenId,
            'hint' => '',
        ])
    </div>

    <div class="bilingual-pane {{ $initialBahasa === '2' ? 'active' : '' }}" data-bilingual-pane="2" @if ($initialBahasa !== '2') hidden @endif>
        <div class="form-group required">
            <label class="control-label" for="judul_en">News Title (English)</label>
            <input type="text" id="judul_en" name="judul_en" class="form-control" maxlength="255"
                   value="{{ $judulEn }}"
                   placeholder="Example: BAPETEN Holds NPP Regulatory Supervision Outreach in Jakarta">
            <span class="form-hint">Ditampilkan saat pengunjung memilih bahasa English di portal publik. Anda juga dapat mengisi kedua bahasa dengan berpindah pilihan radio Bahasa di atas.</span>
        </div>

        @include('admin.posts._editor', [
            'for' => 'abstrak_en',
            'label' => 'Abstract / Summary (English)',
            'jenis' => 'abstrak',
            'value' => $abstrakEn,
            'placeholder' => 'Short news summary in English...',
            'hint' => '',
        ])

        @include('admin.posts._editor', [
            'for' => 'konten_en',
            'label' => 'Article Content (English)',
            'jenis' => 'konten',
            'value' => $kontenEn,
            'placeholder' => 'Write the article content in English here...',
            'hint' => '',
        ])
    </div>
</div>

<script>
    (function () {
        document.querySelectorAll('[data-bilingual-panel]').forEach(function (panel) {
            if (panel.dataset.bilingualInit) return;
            panel.dataset.bilingualInit = '1';

            var form = panel.closest('form');
            if (!form) return;

            var radios = form.querySelectorAll('input[type="radio"][name="bahasa"]');
            var panes = panel.querySelectorAll('[data-bilingual-pane]');
            var judulId = panel.querySelector('#judul');
            var judulEn = panel.querySelector('#judul_en');

            function syncRequired(activeVal) {
                var hasId = judulId && judulId.value.trim() !== '';
                var hasEn = judulEn && judulEn.value.trim() !== '';

                if (judulId) {
                    judulId.required = (activeVal === '1' && !hasEn);
                }
                if (judulEn) {
                    judulEn.required = (activeVal === '2' && !hasId);
                }
            }

            function activatePane(val) {
                var target = (val === '2') ? '2' : '1';
                panes.forEach(function (p) {
                    var match = p.getAttribute('data-bilingual-pane') === target;
                    p.classList.toggle('active', match);
                    p.hidden = !match;
                });
                syncRequired(target);
            }

            function currentRadioVal() {
                var checked = form.querySelector('input[type="radio"][name="bahasa"]:checked');
                return checked ? String(checked.value) : '1';
            }

            radios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (radio.checked) {
                        activatePane(String(radio.value));
                    }
                });
            });

            if (judulId) {
                judulId.addEventListener('input', function () { syncRequired(currentRadioVal()); });
            }
            if (judulEn) {
                judulEn.addEventListener('input', function () { syncRequired(currentRadioVal()); });
            }

            form.addEventListener('invalid', function (e) {
                var hiddenPane = e.target && e.target.closest ? e.target.closest('[data-bilingual-pane]') : null;
                if (hiddenPane && hiddenPane.hidden && panel.contains(hiddenPane)) {
                    activatePane(hiddenPane.getAttribute('data-bilingual-pane'));
                }
            }, true);

            form.addEventListener('reset', function () {
                window.setTimeout(function () {
                    activatePane(currentRadioVal());
                }, 0);
            });

            activatePane(currentRadioVal());
        });
    })();
</script>
