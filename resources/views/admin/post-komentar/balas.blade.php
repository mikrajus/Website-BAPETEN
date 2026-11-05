@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Balas Komentar')

@section('content')
        <x-admin.page-header
            title="Balas Komentar"
            parent="Detail Komentar"
            parent-route="admin.post-komentar.show"
            :parent-params="[$induk->id]"
            active="Balas"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-comment"></i> Komentar yang Dibalas</h3>
    </div>
    <div class="box-body">
        <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th class="w-160">Berita</th>
                    <td>
                        <a href="{{ route('admin.posts.show', $induk->post_id) }}" class="t-strong">
                            {{ $induk->post->judul ?? '-' }} <i class="fa fa-external-link"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <th>Pengirim</th>
                    <td>
                        <span class="t-strong">{{ $induk->author ?: '(tanpa nama)' }}</span>
                        @if ($induk->author_email)
                            <span class="email">{{ $induk->author_email }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>
                        @php($w = Html::waktu($induk->created_at))
                        {{ $w['absolut'] }} <span class="t-sub">({{ $w['relatif'] }})</span>
                    </td>
                </tr>
                <tr>
                    <th>Isi Komentar</th>
                    <td>
                        @if (blank($induk->konten))
                            <span class="isi-kosong"><i class="fa fa-exclamation-triangle"></i> Komentar dikirim tanpa teks</span>
                        @else
                            <div class="isi-penuh">{{ Html::plain($induk->konten) }}</div>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>

<form action="{{ route('admin.post-komentar.balas-kirim', $induk->id) }}" method="POST">
    @csrf

    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-reply"></i> Tulis Balasan</h3>
        </div>

        <div class="box-body">
            @if ($induk->post)
                <div class="callout callout-info mb-12">
                    <i class="fa fa-newspaper-o"></i> Balasan akan tampil sebagai komentar terbaru pada
                    <strong>berita ini</strong> dan langsung berstatus Disetujui.
                    Penulis memakai akun admin Anda.
                </div>
            @endif
            <div class="form-group">
                <label class="control-label" for="konten">Isi Balasan <span class="t-red">*</span></label>
                <textarea id="konten" name="konten" class="form-control" rows="6" required autofocus
                          placeholder="Tulis balasan untuk komentar ini&hellip;"></textarea>
                @error('konten')<span class="help-block t-red">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="box-footer clearfix">
            <div class="aksi-kanan">
                <a href="{{ url()->previous() }}" class="btn btn-default btn-flat"><i class="fa fa-times"></i> Batal</a>
                <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-send"></i> Kirim Balasan</button>
            </div>
        </div>
    </div>
</form>
        </section>
@endsection