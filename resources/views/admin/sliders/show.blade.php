@extends('admin.layout')

@section('title', 'Detail Slider')

@section('content')
        <x-admin.page-header
            title="Detail Slider"
            subtitle="#{{ $slider->id }}"
            small-class="t-sub"
            parent="Banner Slider"
            parent-route="admin.sliders.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-image"></i> Detail Banner Slider <small class="t-sub">#{{ $slider->id }}</small></h3>
        <div class="box-tools">
            <div class="baris-flex">
                <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-primary btn-sm btn-flat"
                   title="Ubah slider ini">
                    <i class="fa fa-pencil"></i> Edit
                </a>
                <form class="d-ib m-0" action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST"
                      onsubmit="return confirm('Hapus slider &quot;{{ addslashes($slider->title) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus slider ini">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-default btn-sm btn-flat">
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
                    <th class="w-170">Judul</th>
                    <td class="t-strong">{{ $slider->title }}</td>
                </tr>
                <tr>
                    <th>Tipe</th>
                    <td>
                        @if ((string) $slider->type === '1')
                            <span class="label label-primary"><i class="fa fa-video-camera"></i> Video</span>
                        @else
                            <span class="label label-primary"><i class="fa fa-image"></i> Gambar</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>URL Tautan</th>
                    <td>
                        @if ($slider->url)
                            <a href="{{ $slider->url }}" target="_blank" rel="noopener">
                                {{ $slider->url }} <i class="fa fa-external-link"></i>
                            </a>
                        @else
                            <span class="t-sub">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Video URL</th>
                    <td>
                        @if ($slider->video_url)
                            <a href="{{ $slider->video_url }}" target="_blank" rel="noopener">
                                {{ $slider->video_url }} <i class="fa fa-external-link"></i>
                            </a>
                        @else
                            <span class="t-sub">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Nama File Media</th>
                    <td>{{ $slider->file ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Urutan Tampil</th>
                    <td><code>{{ $slider->order }}</code></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ((int) $slider->is_active === 1)
                            <span class="label label-success">Aktif</span>
                        @else
                            <span class="label label-default">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $slider->description ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>
                        {{ \App\Support\Html::waktu($slider->created_at)['absolut'] }}
                        <span class="t-sub">oleh {{ $createdBy }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Diperbarui</th>
                    <td>
                        {{ \App\Support\Html::waktu($slider->updated_at)['absolut'] }}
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