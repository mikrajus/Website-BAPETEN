@extends('admin.layout')

@section('title', 'Edit Berita')

@section('content')
        <x-admin.page-header
            title="Edit Berita"
            parent="Kelola Berita"
            parent-route="admin.posts.index"
            active="Edit Berita #{{ $post->id }}"
        />

        <section class="content">

            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> Isi Berita <small class="text-muted">#{{ $post->id }}</small></h3>
                    </div>

                    <div class="box-body pt-18">
                        <div class="form-group required">
                            <label class="control-label">Bahasa</label>
                            <div class="radio-satu-baris">
                                @foreach ($bahasaOptions as $value => $label)
                                    <label class="radio-inline">
                                        <input type="radio" name="bahasa" value="{{ $value }}"
                                               {{ (string) old('bahasa', (string) ($post->bahasa ?: '1')) === (string) $value ? 'checked' : '' }}>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group required">
                            <label class="control-label" for="judul">Judul Berita</label>
                            <input type="text" id="judul" name="judul" class="form-control" maxlength="255" required
                                   value="{{ old('judul', $post->judul) }}"
                                   placeholder="Contoh: BAPETEN Gelar Sosialisasi Pengawasan PLTN di Jakarta">
                            <span class="form-hint">Maksimal 255 karakter.</span>
                        </div>

                        <div class="form-group" data-gambar-unggah>
                            <label class="control-label" for="thumbnail">Thumbnail</label>
                            <input type="file" id="thumbnail" name="thumbnail" class="form-control" accept="image/*" data-gambar-input>
                            <span class="form-hint">jpg/jpeg/png/gif/webp, Kosongkan bila tidak diganti.</span>
                            @if ($post->thumbnail && $post->thumbnail_url)
                                <div class="gambar-unggah-prev" data-gambar-lama>
                                    <img class="gambar-unggah-img" src="{{ $post->thumbnail_url }}" alt="Thumbnail saat ini">
                                    <span class="gambar-unggah-label">Thumbnail saat ini</span>
                                </div>
                            @endif
                            <div class="gambar-unggah-prev" data-gambar-prev hidden>
                                <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau thumbnail">
                                <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan thumbnail">
                                    <i class="fa fa-times"></i> Hapus
                                </button>
                            </div>
                        </div>

                        @php
                            $existingImageNews = $post->image_news_list;
                        @endphp
                        <div class="form-group" data-gambar-multi-unggah data-max="{{ \App\Models\Post::MAX_IMAGE_NEWS }}">
                            <input type="hidden" name="image_news_managed" value="1">
                            <label class="control-label" for="image_news">
                                Gambar Berita
                                <span class="gambar-multi-counter" data-gambar-multi-counter>{{ count($existingImageNews) }} / {{ \App\Models\Post::MAX_IMAGE_NEWS }} gambar</span>
                            </label>
                            <input type="file" id="image_news" name="image_news[]" class="form-control" accept="image/*" multiple data-gambar-multi-input>
                            <span class="form-hint">jpg/jpeg/png/webp, maksimal 6MB per file, hingga {{ \App\Models\Post::MAX_IMAGE_NEWS }} gambar. Anda bisa menambah gambar baru atau menghapus gambar yang sudah ada.</span>
                            <div class="gambar-multi-warn" data-gambar-multi-warn hidden></div>
                            <div class="gambar-multi-grid" data-gambar-multi-grid>
                                @foreach ($existingImageNews as $imgPath)
                                    <div class="gambar-multi-item" data-gambar-multi-lama>
                                        <input type="hidden" name="keep_image_news[]" value="{{ $imgPath }}">
                                        <img src="{{ \App\Support\MediaUrl::src($imgPath, 'image-news') }}" alt="Gambar berita tersimpan">
                                        <button type="button" class="gambar-multi-remove" data-gambar-multi-remove-lama title="Hapus gambar ini">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @include('admin.posts._editor', [
                            'for' => 'abstrak',
                            'label' => 'Abstrak / Ringkasan',
                            'jenis' => 'abstrak',
                            'value' => old('abstrak', $post->abstrak),
                        ])

                        @include('admin.posts._editor', [
                            'for' => 'konten',
                            'label' => 'Isi / Konten Berita',
                            'jenis' => 'konten',
                            'value' => old('konten', $post->konten),
                        ])

                        <div class="form-group">
                            <label class="control-label" for="sumber">Sumber Berita</label>
                            <input type="text" id="sumber" name="sumber" class="form-control" maxlength="128"
                                   value="{{ old('sumber', $post->sumber) }}" placeholder="Contoh: Humas, DP2FRZR">
                        </div>
                    </div>
                </div>

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-info-circle"></i> Kategori &amp; Publikasi</h3>
                    </div>

                    <div class="box-body pt-18">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group required">
                                    <label class="control-label">Publish ke Server</label>
                                    <div class="radio-satu-baris">
                                        @foreach ($jenisServerOptions as $value => $label)
                                            <label class="radio-inline">
                                                <input type="radio" name="jenis_server" value="{{ $value }}"
                                                       {{ (string) old('jenis_server', (string) ($post->jenis_server ?: '1')) === (string) $value ? 'checked' : '' }}>
                                                {{ $label }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group required">
                                    <label class="control-label">Status</label>
                                    <div class="radio-satu-baris">
                                        @foreach ($statuses as $s)
                                            <label class="radio-inline">
                                                <input type="radio" name="status_id" value="{{ $s->id }}"
                                                       {{ (string) old('status_id', $post->status_id) === (string) $s->id ? 'checked' : '' }}>
                                                {{ ucfirst($s->nama_status) }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group required">
                                    <label class="control-label" for="kategori_id">Kategori</label>
                                    <select id="kategori_id" name="kategori_id" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($kategoris as $k)
                                            <option value="{{ $k->id }}" {{ (string) old('kategori_id', $post->kategori_id) === (string) $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" for="tgl_tayang">Tanggal Tayang</label>
                                    <input type="date" id="tgl_tayang" name="tgl_tayang" class="form-control"
                                           value="{{ old('tgl_tayang', $post->tgl_tayang) }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group required">
                            <label class="control-label">Status Komentar</label>
                            <div class="radio-satu-baris">
                                @foreach ($statusKomentarOptions as $value => $label)
                                    <label class="radio-inline">
                                        <input type="radio" name="status_komentar" value="{{ $value }}"
                                               {{ (string) old('status_komentar', (string) ($post->status_komentar ?? '0')) === (string) $value ? 'checked' : '' }}>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" for="galeri_id">Galeri</label>
                                    <select id="galeri_id" name="galeri_id" class="form-control">
                                        <option value="">-- Tanpa Galeri --</option>
                                        @foreach ($galeris as $g)
                                            <option value="{{ $g->id }}" {{ (string) old('galeri_id', $post->galeri_id) === (string) $g->id ? 'selected' : '' }}>
                                                {{ $g->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" for="menu_id">Menu Terkait</label>
                                    <select id="menu_id" name="menu_id" class="form-control">
                                        <option value="">-- Tanpa Menu --</option>
                                        @foreach ($menus as $m)
                                            <option value="{{ $m['id'] }}" {{ (string) old('menu_id', $post->menu_id) === (string) $m['id'] ? 'selected' : '' }}>
                                                {{ $m['label'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box-footer clearfix">
                        <button type="submit" class="btn btn-primary btn-flat pull-right">
                            <i class="fa fa-save"></i> Simpan Perubahan
                        </button>
                        <button type="reset" class="btn btn-default btn-flat">Reset Form</button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-default btn-flat">Batal</a>
                    </div>
                </div>
            </form>
        </section>
@endsection

@section('scripts')
    @include('admin/partials/gambar-unggah-script')
    @include('admin.posts._editor-script')
@endsection