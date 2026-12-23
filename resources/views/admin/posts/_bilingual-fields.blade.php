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
