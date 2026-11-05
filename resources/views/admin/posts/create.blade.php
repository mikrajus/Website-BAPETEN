@extends('admin.layout')

@section('title', 'Tambah Berita')

@section('content')
        <x-admin.page-header
            title="Tambah Berita"
            parent="Kelola Berita"
            parent-route="admin.posts.index"
        />

        <section class="content">

            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-pencil-square-o"></i> Tambah Berita</h3>
                    </div>

                    <div class="box-body pt-18">
                        <div class="form-group required">
                            <label class="control-label">Bahasa</label>
                            <div class="radio-satu-baris">
                                @foreach ($bahasaOptions as $value => $label)
                                    <label class="radio-inline">
                                        <input type="radio" name="bahasa" value="{{ $value }}"
                                               {{ (string) old('bahasa', '1') === $value ? 'checked' : '' }}>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group required">
                            <label class="control-label" for="judul">Judul Berita</label>
                            <input type="text" id="judul" name="judul" class="form-control" maxlength="255" required
                                   value="{{ old('judul') }}"
                                   placeholder="Contoh: BAPETEN Gelar Sosialisasi Pengawasan PLTN di Jakarta">
                        </div>

                        <div class="form-group" data-gambar-unggah>
                            <label class="control-label" for="thumbnail">Thumbnail</label>
                            <input type="file" id="thumbnail" name="thumbnail" class="form-control" accept="image/*" data-gambar-input>
                            <span class="form-hint">jpg/jpeg/png/gif/webp.</span>
                            <div class="gambar-unggah-prev" data-gambar-prev hidden>
                                <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau thumbnail">
                                <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan thumbnail">
                                    <i class="fa fa-times"></i> Hapus
                                </button>
                            </div>
                        </div>

                        <div class="form-group" data-gambar-unggah>
                            <label class="control-label" for="image_news">Gambar Berita</label>
                            <input type="file" id="image_news" name="image_news" class="form-control" accept="image/*" data-gambar-input>
                            <span class="form-hint">jpg/jpeg/png/webp, maksimal 6MB. Gambar ini akan ditampilkan pada halaman isi/detail berita.</span>
                            <div class="gambar-unggah-prev" data-gambar-prev hidden>
                                <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau gambar berita">
                                <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan gambar berita">
                                    <i class="fa fa-times"></i> Hapus
                                </button>
                            </div>
                        </div>

                        @include('admin.posts._editor', [
                            'for' => 'abstrak',
                            'label' => 'Abstrak / Ringkasan',
                            'jenis' => 'abstrak',
                            'value' => old('abstrak'),
                            'hint' => '',
                        ])

                        @include('admin.posts._editor', [
                            'for' => 'konten',
                            'label' => 'Isi / Konten Berita',
                            'jenis' => 'konten',
                            'value' => old('konten'),
                            'hint' => '',
                        ])

                        <div class="form-group">
                            <label class="control-label" for="sumber">Sumber Berita</label>
                            <input type="text" id="sumber" name="sumber" class="form-control" maxlength="128"
                                   value="{{ old('sumber') }}" placeholder="Contoh: Humas, DP2FRZR">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group required">
                                    <label class="control-label">Publish ke Server</label>
                                    <div class="radio-satu-baris">
                                        @foreach ($jenisServerOptions as $value => $label)
                                            <label class="radio-inline">
                                                <input type="radio" name="jenis_server" value="{{ $value }}"
                                                       {{ (string) old('jenis_server', '1') === $value ? 'checked' : '' }}>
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
                                                       {{ (string) old('status_id', 2) === (string) $s->id ? 'checked' : '' }}>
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
                                            <option value="{{ $k->id }}" {{ (string) old('kategori_id') === (string) $k->id ? 'selected' : '' }}>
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
                                           value="{{ old('tgl_tayang', now()->format('Y-m-d')) }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group required">
                            <label class="control-label">Status Komentar</label>
                            <div class="radio-satu-baris">
                                @foreach ($statusKomentarOptions as $value => $label)
                                    <label class="radio-inline">
                                        <input type="radio" name="status_komentar" value="{{ $value }}"
                                               {{ (string) old('status_komentar', '0') === $value ? 'checked' : '' }}>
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
                                            <option value="{{ $g->id }}" {{ (string) old('galeri_id') === (string) $g->id ? 'selected' : '' }}>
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
                                            <option value="{{ $m['id'] }}" {{ (string) old('menu_id') === (string) $m['id'] ? 'selected' : '' }}>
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
                            <i class="fa fa-save"></i> Simpan Berita
                        </button>
                        <button type="reset" class="btn btn-default btn-flat">Reset Form</button>
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-default btn-flat">Batal</a>
                    </div>
                </div>
            </form>
        </section>
@endsection

@section('scripts')
    @include('admin.partials.gambar-unggah-script')
    @include('admin.posts._editor-script')
@endsection