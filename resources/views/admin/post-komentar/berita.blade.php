@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Komentar: ' . $post->judul)

@section('content')
        @php
            $BATAS_ISI = 280;
        @endphp

        <x-admin.page-header
            title="Komentar Berita"
            parent="Komentar Berita"
            parent-route="admin.post-komentar.index"
            active="{{ Html::excerpt($post->judul, 60) }}"
        />

        <section class="content">

<div class="callout callout-info box-judul-berita mb-12">
    <i class="fa fa-newspaper-o"></i>
    <strong>{{ Html::excerpt($post->judul, 90) }}</strong>
    <div class="t-sub mt-3">
        {{ optional($post->kategori)->nama_kategori ?? 'Tanpa kategori' }}
        &middot; Tayang: {{ Html::waktu($post->tgl_tayang)['absolut'] }}
    </div>
    <div class="d-flex gap-8 mt-8 flex-wrap">
        <a href="{{ route('admin.posts.show', $post->id) }}" class="btn btn-info btn-sm btn-flat">
            <i class="fa fa-file-text-o"></i> Buka Detail Berita
        </a>
        <a href="{{ route('admin.post-komentar.index') }}" class="btn btn-default btn-sm btn-flat">
            <i class="fa fa-arrow-left"></i> Semua Komentar
        </a>
    </div>
</div>

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-list"></i> Daftar Komentar</h3>
    </div>

    <form method="GET" action="{{ route('admin.post-komentar.berita', $post->id) }}" class="box-header with-border py-10"
         >
        <div class="baris-flex-end">
            <div class="flex-240">
                <label class="control-label fs-12" for="q">Cari di berita ini</label>
                <input type="search" id="q" name="q" class="form-control" value="{{ $q }}"
                       placeholder="Nama, email, isi, atau no. komentar&hellip;">
            </div>
            <div class="flex-none">
                <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-search"></i> Cari</button>
                <a href="{{ route('admin.post-komentar.berita', $post->id) }}" class="btn btn-default btn-flat">Reset</a>
            </div>
        </div>
    </form>

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover table-komentar">
                <thead>
                    <tr>
                        <th class="w-190">Pengirim</th>
                        <th>Isi Komentar</th>
                        <th class="w-120">Waktu</th>
                        <th class="w-110 t-align-c">Status</th>
                        <th class="w-280 t-align-c">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($komentars as $k)
                        @php
                            $isi     = Html::plain($k->konten);
                            $panjang = mb_strlen($isi);
                            $potong  = $panjang > $BATAS_ISI;
                            $w       = Html::waktu($k->created_at);
                        @endphp
                        <tr class="komentar-baris" data-id="{{ $k->id }}">
                            <td class="pengirim">
                                {{ $k->author ?: '(tanpa nama)' }}
                                @if ($k->author_email)
                                    <span class="email">{{ $k->author_email }}</span>
                                @endif
                                @if ((int) $k->parent > 0)
                                    <span class="label label-default" title="Balasan admin">Balasan</span>
                                @endif
                            </td>
                            <td class="kol-isi">
                                @if ($isi === '')
                                    <span class="isi-kosong"><i class="fa fa-exclamation-triangle"></i> Komentar dikirim tanpa teks</span>
                                @else
                                    <span class="isi-ringkas">{{ Html::excerpt($isi, $BATAS_ISI, '') }}</span>
                                    @if ($potong)
                                        <button type="button" class="buka-isi">
                                            <i class="fa fa-angle-double-down"></i>
                                            Lihat {{ number_format($panjang - $BATAS_ISI) }} karakter lainnya
                                        </button>
                                        <div class="isi-potong isi-penuh">{{ $isi }}</div>
                                    @endif
                                @endif
                            </td>
                            <td class="waktu" title="{{ $w['absolut'] }}">{{ $w['relatif'] }}</td>
                            <td class="kol-status t-align-c">
                                @if ((string) $k->approved === '1')
                                    <span class="label label-success">Disetujui</span>
                                @else
                                    <span class="label label-warning">Pending</span>
                                @endif
                            </td>
                            <td class="kol-aksi t-align-c">
                                <div class="aksi-tengah">
                                    <a href="{{ route('admin.post-komentar.show', $k->id) }}" class="btn btn-info btn-sm btn-flat"
                                       title="Lihat detail komentar ini">
                                        <i class="fa fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('admin.post-komentar.edit', $k->id) }}" class="btn btn-primary btn-sm btn-flat"
                                       title="Ubah pengirim atau isi komentar ini">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    <a href="{{ route('admin.post-komentar.balas', $k->id) }}" class="btn btn-default btn-sm btn-flat"
                                       title="Balas komentar ini">
                                        <i class="fa fa-reply"></i> Balas
                                    </a>
                                    <form action="{{ route('admin.post-komentar.destroy', $k->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus komentar dari &quot;{{ addslashes($k->author ?: 'tanpa nama') }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus komentar ini">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-comments"></i></div>
                                    <p>{{ $q !== '' ? 'Tidak ada komentar yang cocok' : 'Belum ada komentar' }}</p>
                                    <span>
                                        @if ($q !== '')
                                            Coba kata kunci lain.
                                        @else
                                            Berita ini belum mendapat komentar.
                                        @endif
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer clearfix small">
        <span class="pull-left muted-12">
            Menampilkan {{ $komentars->firstItem() ?? 0 }}&ndash;{{ $komentars->lastItem() ?? 0 }} dari {{ $komentars->total() }} komentar
        </span>
        <div class="pull-right mt-n6">
            {{ $komentars->links() }}
        </div>
    </div>
</div>
        </section>

        @include('admin.post-komentar._script')
@endsection