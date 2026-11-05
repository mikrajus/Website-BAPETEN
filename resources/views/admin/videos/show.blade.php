@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Detail Video')

@section('content')
        <x-admin.page-header
            title="Detail Video"
            parent="Video"
            parent-route="admin.video.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-video-camera"></i> Detail Video <small class="t-sub">#{{ $video->id }}</small></h3>
        <div class="box-tools">
            <div class="baris-flex">
                <a href="{{ route('admin.video.edit', $video->id) }}" class="btn btn-primary btn-sm btn-flat"
                   title="Ubah video ini">
                    <i class="fa fa-pencil"></i> Edit
                </a>
                <form class="d-ib m-0" action="{{ route('admin.video.destroy', $video->id) }}" method="POST"
                      onsubmit="return confirm('Hapus video &quot;{{ addslashes($video->title) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus video ini">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
                <a href="{{ route('admin.video.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="box-body">
        @if ($video->url)
            <div class="embed-responsive embed-responsive-16by9 maxw-720 mb-16">
                <iframe class="embed-responsive-item" src="{{ $video->url }}" allowfullscreen title="{{ $video->title }}"></iframe>
            </div>
        @endif

        <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th class="w-170">Judul</th>
                    <td class="t-strong">{{ $video->title }}</td>
                </tr>
                <tr>
                    <th>URL Video</th>
                    <td>
                        @if ($video->url)
                            <a href="{{ $video->url }}" target="_blank" rel="noopener">
                                {{ $video->url }} <i class="fa fa-external-link"></i>
                            </a>
                        @else
                            <span class="t-sub">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Urutan Tampil</th>
                    <td><code>{{ $video->order }}</code></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ((int) $video->is_active === 1)
                            <span class="label label-success">Aktif</span>
                        @else
                            <span class="label label-default">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $video->description ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>
                        {{ Html::waktu($video->created_at)['absolut'] }}
                        <span class="t-sub">oleh {{ $createdBy }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Diperbarui</th>
                    <td>
                        {{ Html::waktu($video->updated_at)['absolut'] }}
                        <span class="t-sub">oleh {{ $updatedBy }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>
        </section>
@endsection