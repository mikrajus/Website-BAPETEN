@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Video')

@section('content')
    <x-admin.page-header title="Video" />

    <section class="content">

        @if ($videos->total() > 0)
            <div class="info-daftar">
                Menampilkan {{ $videos->firstItem() }}&ndash;{{ $videos->lastItem() }} dari
                {{ number_format($videos->total()) }} video
            </div>
        @endif

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-video-camera"></i> Daftar Video</h3>
                <div class="box-tools">
                    <a href="{{ route('admin.video.create') }}" class="btn btn-success btn-flat btn-sm">
                        <i class="fa fa-plus"></i> Tambah Video
                    </a>
                </div>
            </div>

            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="w-60 t-align-c">No</th>
                                <th>Judul</th>
                                <th class="col-url-video">URL Video</th>
                                <th class="w-150">Dibuat</th>
                                <th class="w-160">Status</th>
                                <th class="w-270">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($videos as $v)
                                @php $w = Html::waktu($v->created_at); @endphp
                                <tr>
                                    <td class="t-align-c">{{ $videos->firstItem() + $loop->index }}</td>
                                    <td class="t-strong">
                                        {{ Str::limit($v->title, 50) }}
                                        @if ($v->description)
                                            <div class="t-sub">{{ Html::excerpt($v->description, 80) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @php $thumb = Html::youtubeThumb($v->url); @endphp
                                        @if ($v->url)
                                            <a href="{{ $v->url }}" target="_blank" rel="noopener" class="video-url"
                                                title="Buka video di tab baru: {{ $v->url }}">
                                                @if ($thumb)
                                                    <img src="{{ $thumb }}" alt="Thumbnail video: {{ $v->title }}" class="video-thumb"
                                                        width="120" height="68" loading="lazy">
                                                @else
                                                    <span class="video-thumb placeholder"><i class="fa fa-video-camera"></i></span>
                                                @endif
                                                <span class="video-url-teks">
                                                    <i class="fa fa-external-link"></i> {{ Str::limit($v->url, 60) }}
                                                </span>
                                            </a>
                                        @else
                                            <span class="t-sub">&ndash;</span>
                                        @endif
                                    </td>
                                    <td class="waktu" title="{{ $w['relatif'] }}">{{ $w['absolut'] }}</td>
                                    <td>
                                        @include('admin.partials.toggle-status', [
                                            'route' => route('admin.video.toggle', $v->id),
                                            'aktif' => (int) $v->is_active === 1,
                                            'title' => (int) $v->is_active === 1
                                                ? 'Video aktif. Klik untuk menonaktifkan.'
                                                : 'Video nonaktif. Klik untuk mengaktifkan.',
                                        ])
                                    </td>
                                    <td>
                                        <div class="aksi-kiri">
                                            <a href="{{ route('admin.video.show', $v->id) }}"
                                                class="btn btn-info btn-sm btn-flat" title="Lihat detail video ini">
                                                <i class="fa fa-eye"></i> Lihat
                                            </a>
                                            <a href="{{ route('admin.video.edit', $v->id) }}"
                                                class="btn btn-warning btn-sm btn-flat" title="Ubah video ini">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-default btn-sm btn-flat dropdown-toggle"
                                                        data-dropdown title="Aksi lainnya">
                                                    Lainnya <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    @if ($v->url)
                                                        <li>
                                                            <a href="{{ $v->url }}" target="_blank" rel="noopener" title="Buka video di tab baru">
                                                                <i class="fa fa-external-link"></i> Buka video
                                                            </a>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <form action="{{ route('admin.video.destroy', $v->id) }}" method="POST"
                                                              onsubmit="return confirm('Hapus video &quot;{{ addslashes($v->title) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="teks-hapus" title="Hapus video ini">
                                                                <i class="fa fa-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty">
                                            <div class="empty-ico"><i class="fa fa-video-camera"></i></div>
                                            <p>Tidak ada video</p>
                                            <span>Tambahkan video baru dari tombol "Tambah Video".</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="box-footer small">
                <div class="pull-right mt-n6">
                    {{ $videos->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    @include('admin.partials.dropdown-script')
@endsection