@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Detail Komentar')

@section('content')
        <x-admin.page-header
            title="Detail Komentar"
            parent="Komentar Berita"
            parent-route="admin.post-komentar.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-comment"></i> Detail Komentar</h3>
        <div class="box-tools">
            <div class="baris-flex">
                <a href="{{ route('admin.post-komentar.edit', $komentar->id) }}" class="btn btn-primary btn-sm btn-flat"
                   title="Ubah pengirim atau isi komentar ini">
                    <i class="fa fa-pencil"></i> Edit
                </a>
                <a href="{{ route('admin.post-komentar.balas', $komentar->id) }}" class="btn btn-default btn-sm btn-flat"
                   title="Balas komentar ini">
                    <i class="fa fa-reply"></i> Balas
                </a>
                <form class="d-ib m-0" action="{{ route('admin.post-komentar.destroy', $komentar->id) }}" method="POST"
                      onsubmit="return confirm('Hapus komentar ini? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus komentar ini">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
                <a href="{{ route('admin.post-komentar.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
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
                        <div class="mt-6">
                            <a href="{{ route('admin.post-komentar.berita', $komentar->post_id) }}" class="btn btn-default btn-sm btn-flat">
                                <i class="fa fa-list"></i> Semua komentar berita ini
                            </a>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Penulis</th>
                    <td>{{ $komentar->author ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $komentar->author_email ?: '-' }}</td>
                </tr>
                <tr>
                    <th>URL</th>
                    <td>{{ $komentar->author_url ?: '-' }}</td>
                </tr>
                <tr>
                    <th>IP Address</th>
                    <td>{{ $komentar->author_ip ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Browser</th>
                    <td>{{ $komentar->browser ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ((string) $komentar->approved === '1')
                            <span class="label label-success">Disetujui</span>
                        @else
                            <span class="label label-warning">Pending</span>
                        @endif
                    </td>
                </tr>
                @if ((int) $komentar->parent > 0)
                    <tr>
                        <th>Membalas</th>
                        <td>
                            <a href="{{ route('admin.post-komentar.show', $komentar->parent) }}" class="t-strong">
                                <i class="fa fa-comment-o"></i> Lihat komentar induk
                            </a>
                        </td>
                    </tr>
                @endif
                <tr>
                    <th>Tanggal</th>
                    <td>
                        @php($w = Html::waktu($komentar->created_at))
                        {{ $w['absolut'] }}
                        <span class="t-sub">({{ $w['relatif'] }})</span>
                    </td>
                </tr>
                <tr>
                    <th>Isi Komentar</th>
                    <td>
                        @if (blank($komentar->konten))
                            <span class="isi-kosong"><i class="fa fa-exclamation-triangle"></i> Komentar dikirim tanpa teks</span>
                        @else
                            <div class="isi-penuh">{{ Html::plain($komentar->konten) }}</div>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>
        </section>
@endsection
