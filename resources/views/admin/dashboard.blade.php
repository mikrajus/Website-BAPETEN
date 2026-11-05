@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
        <x-admin.page-header title="Dashboard" />

        <section class="content">
            <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-blue">
                        <div class="inner">
                            <h3>{{ number_format($totalPost) }}</h3>
                            <p>Total Berita</p>
                        </div>
                        <div class="icon"><i class="fa fa-file-text-o"></i></div>
                        <a href="{{ route('admin.posts.index') }}" class="small-box-footer">
                            Lihat daftar <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-green">
                        <div class="inner">
                            <h3>{{ number_format($totalSlider) }}</h3>
                            <p>Banner Slider</p>
                        </div>
                        <div class="icon"><i class="fa fa-play"></i></div>
                        <a href="{{ route('admin.sliders.index') }}" class="small-box-footer">
                            Lihat daftar <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-aqua">
                        <div class="inner">
                            <h3>{{ number_format($totalGaleri) }}</h3>
                            <p>Album Galeri</p>
                        </div>
                        <div class="icon"><i class="fa fa-image"></i></div>
                        <a href="{{ route('admin.galeri.index') }}" class="small-box-footer">
                            Lihat daftar <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-yellow">
                        <div class="inner">
                            <h3>{{ number_format($totalVideo) }}</h3>
                            <p>Video</p>
                        </div>
                        <div class="icon"><i class="fa fa-video-camera"></i></div>
                        <a href="{{ route('admin.video.index') }}" class="small-box-footer">
                            Lihat daftar <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-red">
                        <div class="inner">
                            <h3>{{ number_format($totalKomentarPending) }}</h3>
                            <p>Komentar Perlu Moderasi</p>
                        </div>
                        <div class="icon"><i class="fa fa-comments"></i></div>
                        <a href="{{ route('admin.post-komentar.index', ['filter' => 'pending']) }}" class="small-box-footer">
                            Moderasi <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-maroon">
                        <div class="inner">
                            <h3>{{ number_format($totalPengawasan) }}</h3>
                            <p>Data Pengawasan</p>
                        </div>
                        <div class="icon"><i class="fa fa-search"></i></div>
                        <a href="{{ route('admin.pengawasan.index') }}" class="small-box-footer">
                            Lihat daftar <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-navy">
                        <div class="inner">
                            <h3>{{ number_format($totalDokumen) }}</h3>
                            <p>Kelompok Dokumen</p>
                        </div>
                        <div class="icon"><i class="fa fa-file"></i></div>
                        <a href="{{ route('admin.dokumen.index') }}" class="small-box-footer">
                            Lihat daftar <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="small-box bg-yellow">
                        <div class="inner">
                            <h3>{{ number_format($totalUser) }}</h3>
                            <p>Pengguna Terdaftar</p>
                        </div>
                        <div class="icon"><i class="fa fa-user"></i></div>
                        <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                            Kelola user <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-file-text-o"></i> Berita Terbaru</h3>
                            <div class="box-tools">
                                <a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-flat">Lihat Semua <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                        <div class="box-body no-padding">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="w-70">ID</th>
                                            <th>Judul</th>
                                            <th class="w-160">Kategori</th>
                                            <th class="w-90 t-align-c">Status</th>
                                            <th class="w-110 t-align-c">Tayang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($latestPosts as $post)
                                            <tr>
                                                <td><code>#{{ $post->id }}</code></td>
                                                <td class="t-strong">{{ Html::excerpt($post->judul, 50) }}</td>
                                                <td>{{ $post->kategori->nama_kategori ?? '-' }}</td>
                                                <td class="t-align-c">
                                                    @php
                                                        $sts = $post->status->nama_status ?? '';
                                                    @endphp
                                                    @if ($sts === 'Publish')
                                                        <span class="label label-success">Publish</span>
                                                    @else
                                                        <span class="label label-warning">{{ $sts ?: '-' }}</span>
                                                    @endif
                                                </td>
                                                <td class="t-align-c">{{ $post->tgl_tayang ?? '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="t-align-c">Belum ada berita.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="box-footer small">
                            <span class="pull-right muted-12">5 data terbaru dari tabel <code>post</code></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-bolt"></i> Aksi Cepat</h3>
                        </div>
                        <div class="box-body pt-6">
                            <div class="btn-group d-flex flex-col gap-8">
                                <a href="{{ route('admin.posts.create') }}" class="btn btn-success btn-flat btn-block">
                                    <i class="fa fa-plus"></i> Tambah Berita Baru
                                </a>
                                <a href="{{ route('admin.sliders.create') }}" class="btn btn-success btn-flat btn-block">
                                    <i class="fa fa-plus"></i> Tambah Banner Slider
                                </a>
                                <a href="{{ route('admin.galeri.create') }}" class="btn btn-success btn-flat btn-block">
                                    <i class="fa fa-plus"></i> Tambah Album Galeri
                                </a>
                                <a href="{{ route('admin.video.create') }}" class="btn btn-success btn-flat btn-block">
                                    <i class="fa fa-video-camera"></i> Tambah Video
                                </a>
                                <a href="{{ route('admin.pengawasan.create') }}" class="btn btn-success btn-flat btn-block">
                                    <i class="fa fa-search"></i> Tambah Data Pengawasan
                                </a>
                                <a href="{{ route('admin.users.create') }}" class="btn btn-success btn-flat btn-block">
                                    <i class="fa fa-user"></i> Tambah User
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection