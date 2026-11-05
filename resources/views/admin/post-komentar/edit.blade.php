@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Edit Komentar')

@section('content')
<x-admin.page-header
    title="Edit Komentar"
    parent="Detail Komentar"
    parent-route="admin.post-komentar.show"
    :parent-params="[$komentar->id]"
    active="Edit"
/>

<section class="content">

    <form action="{{ route('admin.post-komentar.update', $komentar->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-pencil"></i> Perbarui Komentar</h3>
            </div>

            <div class="box-body">
                <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th class="w-160">Berita</th>
                            <td>
                                <a href="{{ route('admin.posts.show', $komentar->post_id) }}" class="t-strong">
                                    {{ $komentar->post->judul ?? '-' }} <i class="fa fa-external-link"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ((string) $komentar->approved === '1')
                                    <span class="label label-success">Disetujui</span>
                                @else
                                    <span class="label label-warning">Pending</span>
                                @endif
                                <span class="t-sub ml-6">Status tidak diubah lewat halaman
                                    ini.</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>
                                @php($w = Html::waktu($komentar->created_at))
                                {{ $w['absolut'] }} <span class="t-sub">({{ $w['relatif'] }})</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Pengirim <span class="t-red">*</span></th>
                            <td>
                                <input type="text" id="author" name="author" class="form-control"
                                    value="{{ old('author', $komentar->author) }}" maxlength="64" required autofocus>
                                @error('author')<span class="help-block t-red">{{ $message }}</span>@enderror
                            </td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>
                                <input type="email" id="author_email" name="author_email" class="form-control"
                                    value="{{ old('author_email', $komentar->author_email) }}" maxlength="64">
                                @error('author_email')<span class="help-block t-red">{{ $message }}</span>@enderror
                            </td>
                        </tr>
                        <tr>
                            <th>Isi Komentar <span class="t-red">*</span></th>
                            <td>
                                <textarea id="konten" name="konten" class="form-control" rows="6"
                                    required>{{ old('konten', $komentar->konten) }}</textarea>
                                @error('konten')<span class="help-block t-red">{{ $message }}</span>@enderror
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>

            <div class="box-footer clearfix">
                <div class="aksi-kanan">
                    <a href="{{ url()->previous() }}" class="btn btn-default btn-flat"><i class="fa fa-times"></i>
                        Batal</a>
                    <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-save"></i> Simpan
                        Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</section>
@endsection