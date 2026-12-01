@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Edit Album Galeri')

@section('content')
        <x-admin.page-header
            title="Edit Album Galeri"
            parent="Galeri Media"
            parent-route="admin.galeri.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Album Galeri <small class="t-sub">#{{ $galeri->id }}</small></h3>
        <div class="box-tools">
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group required">
                        <label class="control-label" for="name">Nama Album</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="{{ old('name', $galeri->name) }}" required autofocus>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $galeri->description) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="post_id">Terkait Berita (opsional)</label>
                        <select id="post_id" name="post_id" class="form-control">
                            <option value="">-- Tanpa Berita --</option>
                            @foreach ($posts as $p)
                                <option value="{{ $p->id }}" {{ old('post_id', $galeri->post_id) == $p->id ? 'selected' : '' }}>
                                    {{ Html::excerpt($p->judul, 90, '...') ?: '(tanpa judul)' }} &mdash; #{{ $p->id }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">Pilih berita yang relevan dengan album ini (opsional).</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Album
            </button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>

<div class="box box-info">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-folder-open"></i> Kelola File Album</h3>
    </div>

    <div class="box-body pt-12">
        <div class="box box-success mb-16">
            <div class="box-header with-border">
                <h3 class="box-title fs-15"><i class="fa fa-upload"></i> Tambah File</h3>
            </div>
            <form action="{{ route('admin.galeri.files.store', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Tipe</label>
                                <div class="checkbox">
                                    <label>
                                        <input type="radio" name="tipe" value="1" id="tipe-1" {{ (string) old('tipe', '1') === '1' ? 'checked' : '' }} onchange="toggleTipeFile()"> Gambar
                                    </label>
                                    <label class="ml-20">
                                        <input type="radio" name="tipe" value="2" id="tipe-2" {{ (string) old('tipe', '1') === '2' ? 'checked' : '' }} onchange="toggleTipeFile()"> Video
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="order">Urutan</label>
                                <input type="number" id="order" name="order" class="form-control" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-md-5" id="file-field">
                            <div class="form-group required" data-gambar-unggah>
                                <label class="control-label" for="file">File</label>
                                <input type="file" id="file" name="file" class="form-control" required data-gambar-input>
                                <div class="gambar-unggah-prev" data-gambar-prev hidden>
                                    <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau gambar">
                                    <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan berkas">
                                        <i class="fa fa-times"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 d-none" id="url-field">
                            <div class="form-group required">
                                <label class="control-label" for="file_url">URL Video</label>
                                <input type="text" id="file_url" name="file_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-success btn-flat">
                        <i class="fa fa-upload"></i> Unggah File
                    </button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-70">ID</th>
                        <th class="w-100">Preview</th>
                        <th>Nama File</th>
                        <th class="w-110">Tipe</th>
                        <th class="w-70 t-align-c">Urutan</th>
                        <th class="w-120 t-align-c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galeri->files as $f)
                        <tr>
                            <td><code>#{{ $f->id }}</code></td>
                            <td>
                                @if ((string) $f->tipe === '2')
                                    <a href="{{ $f->file }}" target="_blank" class="thumb-sm"><i class="fa fa-play"></i></a>
                                @elseif (\App\Support\MediaUrl::src($f->file, 'galeri'))
                                    <a href="{{ \App\Support\MediaUrl::src($f->file, 'galeri') }}" target="_blank" class="thumb-sm"><i class="fa fa-image"></i></a>
                                @else
                                    <span class="thumb-sm"><i class="fa fa-file"></i></span>
                                @endif
                            </td>
                            <td class="t-strong">{{ $f->file }}</td>
                            <td>
                                @if ((string) $f->tipe === '2')
                                    <span class="label label-danger"><i class="fa fa-play"></i> Video</span>
                                @else
                                    <span class="label label-info"><i class="fa fa-image"></i> Gambar</span>
                                @endif
                            </td>
                            <td class="t-align-c"><code>{{ $f->order }}</code></td>
                            <td class="t-align-c">
                                <form class="d-inline m-0" action="{{ route('admin.galeri.files.destroy', $f->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus file ini dari album?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs btn-flat"><i class="fa fa-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-folder-open-o"></i></div>
                                    <p>Belum ada file pada album ini</p>
                                    <span>Unggah file pertama melalui form di atas.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
        </section>
@endsection

@section('scripts')
<script>
function toggleTipeFile() {
    var isVideo = document.getElementById('tipe-2').checked;
    document.getElementById('file-field').style.display = isVideo ? 'none' : '';
    document.getElementById('url-field').style.display  = isVideo ? '' : 'none';
    document.getElementById('file').required = !isVideo;
    document.getElementById('file_url').required = isVideo;
}
</script>
@include('admin/partials/gambar-unggah-script')
@endsection