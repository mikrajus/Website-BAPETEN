@extends('admin.layout')

@section('title', 'Banner Slider')

@section('content')
<x-admin.page-header title="Banner Slider" />

<section class="content">

    <div class="row">
        <div class="col-xs-6 col-md-6">
            <a href="{{ route('admin.sliders.index', ['status' => 'aktif']) }}" title="Tampilkan hanya slider aktif">
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3>{{ $statistik['aktif'] }}</h3>
                        <p>Aktif</p>
                    </div>
                    <i class="fa fa-check icon"></i>
                    <span class="small-box-footer">
                        @if ($status === 'nonaktif')
                            Selengkapnya <i class="fa fa-arrow-circle-right"></i>
                        @else
                            Selengkapnya <i class="fa fa-arrow-circle-right"></i>
                        @endif
                    </span>
                </div>
            </a>
        </div>
        <div class="col-xs-6 col-md-6">
            <a href="{{ route('admin.sliders.index', ['status' => 'nonaktif']) }}"
                title="Tampilkan hanya slider tidak aktif">
                <div class="small-box bg-navy">
                    <div class="inner">
                        <h3>{{ $statistik['nonaktif'] }}</h3>
                        <p>Tidak aktif</p>
                    </div>
                    <i class="fa fa-ban icon"></i>
                    <span class="small-box-footer">
                        @if ($status === 'nonaktif')
                            Selengkapnya <i class="fa fa-arrow-circle-right"></i>
                        @else
                            Selengkapnya <i class="fa fa-arrow-circle-right"></i>
                        @endif
                    </span>
                </div>
            </a>
        </div>
    </div>

    <div class="info-daftar">
        Menampilkan {{ number_format($sliders->count()) }} slider
        @if ($status === 'aktif')
            aktif
        @elseif ($status === 'nonaktif')
            tidak aktif
        @else
            (semua status)
        @endif
        &middot; total {{ number_format($statistik['total']) }} slider
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-image"></i> Daftar Banner Slider</h3>
            <div class="box-tools">
                <a href="{{ route('admin.sliders.create') }}" class="btn btn-success btn-flat btn-sm">
                    <i class="fa fa-plus"></i> Tambah Slider
                </a>
            </div>
        </div>

        <div class="box-body no-padding">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="w-60 t-align-c">No</th>
                            <th class="w-90">Preview</th>
                            <th>Judul Slider</th>
                            <th class="w-220">URL</th>
                            <th class="w-150">Dibuat</th>
                            <th class="w-160">Status</th>
                            <th class="w-270">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sliders as $s)
                        <tr>
                            <td class="t-align-c">{{ $loop->iteration }}</td>
                            <td>
                                @if ($s->thumb_url)
                                    <img src="{{ $s->thumb_url }}" alt="" class="thumb-sm">
                                @else
                                    <span class="thumb-sm"><i class="fa fa-image"></i></span>
                                @endif
                            </td>
                            <td class="t-strong">
                                {{ Str::limit($s->title, 50) }}
                                @if ($s->file)
                                    <div class="t-sub">{{ $s->file }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($s->url)
                                    <a href="{{ $s->url }}" target="_blank" rel="noopener" title="{{ $s->url }}">
                                        <i class="fa fa-external-link"></i> {{ Str::limit($s->url, 42) }}
                                    </a>
                                @else
                                    <span class="t-sub">&ndash;</span>
                                @endif
                            </td>
                            @php($w = \App\Support\Html::waktu($s->created_at))
                            <td class="waktu" title="{{ $w['relatif'] }}">{{ $w['absolut'] }}</td>
                            <td>
                                @include('admin.partials.toggle-status', [
                                    'route' => route('admin.sliders.toggle', $s->id),
                                    'aktif' => (int) $s->is_active === 1,
                                    'title' => (int) $s->is_active === 1
                                        ? 'Slider aktif. Klik untuk menonaktifkan.'
                                        : 'Slider nonaktif. Klik untuk mengaktifkan.',
                                ])
                            </td>
                            <td>
                                <div class="aksi-kiri">
                                    <a href="{{ route('admin.sliders.show', $s->id) }}"
                                        class="btn btn-info btn-sm btn-flat" title="Lihat detail slider ini">
                                        <i class="fa fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('admin.sliders.edit', $s->id) }}"
                                        class="btn btn-warning btn-sm btn-flat" title="Ubah slider ini">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-default btn-sm btn-flat dropdown-toggle"
                                            data-dropdown title="Aksi lainnya">
                                            Lainnya <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu">
                                            @if ($s->url)
                                                <li>
                                                    <a href="{{ $s->url }}" target="_blank" rel="noopener"
                                                        title="Buka tautan slider di tab baru">
                                                        <i class="fa fa-external-link"></i> Buka tautan
                                                    </a>
                                                </li>
                                            @endif
                                            <li>
                                                <form action="{{ route('admin.sliders.destroy', $s->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Hapus slider &quot;{{ addslashes($s->title) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="teks-hapus" title="Hapus slider ini">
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
                            <td colspan="7">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-image"></i></div>
                                    <p>
                                        @if ($status === 'aktif')
                                            Belum ada slider aktif
                                        @elseif ($status === 'nonaktif')
                                            Belum ada slider tidak aktif
                                        @else
                                            Tidak ada banner slider
                                        @endif
                                    </p>
                                    <span>
                                        @if ($status === 'semua')
                                            Tambahkan banner slider baru dari tombol &ldquo;Tambah Slider&rdquo;.
                                        @else
                                            <a href="{{ route('admin.sliders.index', ['status' => 'semua']) }}">Lihat semua
                                                slider</a>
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
    </div>
</section>
@endsection

@section('scripts')
    @include('admin.partials.dropdown-script')
@endsection