@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Detail Berita')

@section('content')
    @php
        $namaStatus = $post->status->nama_status ?? '';
        $namaTipe = $post->tipe->nama_tipe ?? '';
    @endphp

    <x-admin.page-header
        title="Detail Berita"
        parent="Kelola Berita"
        parent-route="admin.posts.index"
        active="Detail Berita #{{ $post->id }}"
    />

    <section class="content">

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-file-text-o"></i> {{ Html::excerpt($post->judul, 90) }} <small
                        class="t-sub">#{{ $post->id }}</small></h3>
                <div class="box-tools">
                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-warning btn-sm btn-flat">
                        <i class="fa fa-pencil"></i> Edit
                    </a>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-default btn-sm btn-flat">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="table-responsive">
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-150">Kategori</th>
                                    <td>
                                        @if ($post->kategori)
                                            <span class="label label-primary">{{ $post->kategori->nama_kategori }}</span>
                                        @else
                                            <span class="muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if ($namaStatus === 'publish')
                                            <span class="label label-success">Publish</span>
                                        @elseif ($namaStatus === 'draft')
                                            <span class="label label-warning">Draft</span>
                                        @elseif ($namaStatus)
                                            <span class="label label-default">{{ ucfirst($namaStatus) }}</span>
                                        @else
                                            <span class="muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tipe</th>
                                    <td>{{ $namaTipe ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Bahasa</th>
                                    <td>{{ \App\Models\Post::BAHASA[(string) $post->bahasa] ?? $post->bahasa }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Server</th>
                                    <td>{{ \App\Models\Post::JENIS_SERVER[(string) $post->jenis_server] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Komentar</th>
                                    <td>{{ \App\Models\Post::STATUS_KOMENTAR[(string) $post->status_komentar] ?? $post->status_komentar }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Tayang</th>
                                    <td>{{ $post->tgl_tayang ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Berakhir</th>
                                    <td>{{ $post->duration ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="table-responsive">
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-170">Sumber Berita</th>
                                    <td class="t-strong">{{ $post->sumber ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Kode Unit Kerja</th>
                                    <td>{{ $post->unit_id ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Diupload oleh</th>
                                    <td>
                                        @if ($post->penulis)
                                            <span class="t-strong">{{ $post->penulis->username }}</span>
                                            @if (filled($post->penulis->nip))
                                                &middot; NIP {{ $post->penulis->nip }}
                                            @endif
                                        @else
                                            <span class="muted">User #{{ $post->created_by }} (akun tidak
                                                ditemukan)</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Terakhir diubah</th>
                                    <td>
                                        @if ($post->editor)
                                            {{ $post->editor->username }}
                                        @else
                                            <span class="muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Dibuat</th>
                                    <td>{{ $post->created_at ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Diperbarui</th>
                                    <td>{{ $post->updated_at ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Dibaca</th>
                                    <td>{{ number_format($post->lihat) }}x</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Komentar</th>
                                    <td>
                                        <a href="{{ route('admin.post-komentar.index', ['post_id' => $post->id]) }}"
                                           title="Kelola komentar berita ini">{{ number_format($post->komentars_count) }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>URL</th>
                                    <td><code>{{ $post->url ?: '-' }}</code></td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-align-left"></i> Isi Berita</h3>
            </div>
            <div class="box-body">
                @if (!empty($post->image_news_urls))
                    <h4 class="mb-8">Gambar Berita ({{ count($post->image_news_urls) }})</h4>
                    <div class="gambar-multi-grid mb-16">
                        @foreach ($post->image_news_urls as $imgUrl)
                            <div class="gambar-multi-item">
                                <img src="{{ $imgUrl }}" alt="{{ $post->judul }}">
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (filled($post->abstrak))
                    <h4 class="mb-8">Ringkasan</h4>
                    <div class="info-box"
                       >
                        {!! Html::clean($post->abstrak) !!}
                    </div>
                @endif

                <h4 class="mb-8">Konten</h4>
                @if (filled($post->konten))
                    <div class="info-box-padat">
                        {!! Html::clean($post->konten) !!}
                    </div>
                @else
                    <div class="empty p-24">
                        <div class="empty-ico"><i class="fa fa-file-o"></i></div>
                        <p>Konten berita masih kosong</p>
                        <span>Isi berita lewat tombol "Edit" di atas.</span>
                    </div>
                @endif
                @if (filled($post->judul_en) || filled($post->abstrak_en) || filled($post->konten_en))
                    <hr>
                    <h4 class="mb-8"><i class="fa fa-globe"></i> Konten Bahasa Inggris (English)</h4>
                    @if (filled($post->judul_en))
                        <p><strong>Title:</strong> {{ $post->judul_en }}</p>
                    @endif
                    @if (filled($post->abstrak_en))
                        <div class="info-box mb-8">{!! Html::clean($post->abstrak_en) !!}</div>
                    @endif
                    @if (filled($post->konten_en))
                        <div class="info-box-padat">{!! Html::clean($post->konten_en) !!}</div>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endsection