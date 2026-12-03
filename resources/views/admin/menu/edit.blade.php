@extends('admin.layout')

@section('title', 'Edit Menu')

@section('content')
        <x-admin.page-header
            title="Edit Menu"
            parent="Menu"
            parent-route="admin.menu.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Menu <small class="t-sub">#{{ $menu->id }}</small></h3>
        <div class="box-tools">
            <a href="{{ route('admin.menu.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="name">Nama</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $menu->name) }}" required autofocus>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="english_name">Nama Inggris</label>
                        <input type="text" id="english_name" name="english_name" class="form-control" value="{{ old('english_name', $menu->english_name) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="content">Konten (Indonesia)</label>
                        <textarea id="content" name="content" class="form-control" rows="4">{{ old('content', $menu->content) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="content_en">Content (English)</label>
                        <textarea id="content_en" name="content_en" class="form-control" rows="4">{{ old('content_en', $menu->content_en) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="parent">Parent</label>
                        <select id="parent" name="parent" class="form-control">
                            <option value="">-- Tanpa Induk --</option>
                            @foreach ($parents as $p)
                                <option value="{{ $p->id }}" {{ (string) old('parent', $menu->parent) === (string) $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="route">Route</label>
                        <input type="text" id="route" name="route" class="form-control" value="{{ old('route', $menu->route) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="order">Urutan</label>
                        <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $menu->order) }}" min="0">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group" data-gambar-unggah>
                        <label class="control-label" for="data">Gambar</label>
                        <input type="file" id="data" name="data" class="form-control" accept="image/*" data-gambar-input>
                        @php($gambarLama = $menu->data && \App\Support\MediaUrl::isImage($menu->data) ? \App\Support\MediaUrl::src($menu->data, 'menu') : null)
                        @if ($menu->data)
                            <div class="form-hint">
                                Data saat ini: <code>{{ $menu->data }}</code> — pilih file baru untuk mengganti.
                            </div>
                        @else
                            <div class="form-hint">Unggah gambar menu (digunakan untuk menu tipe Frontend).</div>
                        @endif
                        @if ($gambarLama)
                            <div class="gambar-unggah-prev" data-gambar-lama>
                                <img class="gambar-unggah-img" src="{{ $gambarLama }}" alt="Gambar saat ini">
                                <span class="gambar-unggah-label">Gambar saat ini</span>
                            </div>
                        @endif
                        <div class="gambar-unggah-prev" data-gambar-prev hidden>
                            <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau gambar">
                            <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan gambar">
                                <i class="fa fa-times"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="type">Type</label>
                        <select id="type" name="type" class="form-control">
                            <option value="1" {{ (string) old('type', $menu->type ?? '1') === '1' ? 'selected' : '' }}>Backend</option>
                            <option value="2" {{ (string) old('type', $menu->type ?? '1') === '2' ? 'selected' : '' }}>Frontend</option>
                            <option value="3" {{ (string) old('type', $menu->type ?? '1') === '3' ? 'selected' : '' }}>RSS</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="position">Position</label>
                        <select id="position" name="position" class="form-control">
                            <option value="1" {{ (string) old('position', $menu->position ?? '1') === '1' ? 'selected' : '' }}>Kiri</option>
                            <option value="2" {{ (string) old('position', $menu->position ?? '1') === '2' ? 'selected' : '' }}>Atas</option>
                            <option value="3" {{ (string) old('position', $menu->position ?? '1') === '3' ? 'selected' : '' }}>Kanan</option>
                            <option value="4" {{ (string) old('position', $menu->position ?? '1') === '4' ? 'selected' : '' }}>Tengah</option>
                            <option value="5" {{ (string) old('position', $menu->position ?? '1') === '5' ? 'selected' : '' }}>Bawah</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                                Status Aktif
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="is_header" value="1" {{ old('is_header', $menu->is_header) ? 'checked' : '' }}>
                                Status Header
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label" for="kolom">Kolom</label>
                        <input type="number" id="kolom" name="kolom" class="form-control" value="{{ old('kolom', $menu->kolom) }}" min="0">
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection

@section('scripts')
    @include('admin.partials.gambar-unggah-script')
@endsection
