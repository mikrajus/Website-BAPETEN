@use('App\Models\Post')
@use('App\Support\Html')
@use('Illuminate\Support\Arr')
@extends('admin.layout')

@section('title', 'Kelola Berita')

@section('content')
        @php
            // Query string yang sedang aktif, dipakai untuk link "hapus filter" & "reset".
            $queryAktif = array_filter([
                'q'           => $filters['q'],
                'kategori_id' => $filters['kategori_id'],
                'status_id'   => $filters['status_id'],
            ], fn ($value) => $value !== '');

            $hapusFilter = fn (string $key) => route('admin.posts.index', Arr::except($queryAktif, $key));
            $namaKategori = fn ($id) => optional($kategoris->firstWhere('id', (int) $id))->nama_kategori;
            $namaStatus = fn ($id) => optional($statuses->firstWhere('id', (int) $id))->nama_status;
            $portalBase = rtrim((string) config('legacy_media.base_url'), '/')
                ?: 'https://dummy-bapeten.bapeten.go.id';
            $urlBerita = fn ($post) => $portalBase.'/berita/'.$post->id.'-'.$post->url;
        @endphp

        <x-admin.page-header title="Kelola Berita" />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-file-text-o"></i> Daftar Berita</h3>
        <div class="box-tools">
            <a href="{{ route('admin.posts.create') }}" class="btn btn-success btn-flat btn-sm">
                <i class="fa fa-plus"></i> Tambah Berita
            </a>
        </div>
    </div>

    <div class="box-header with-border py-8">
        <form action="{{ route('admin.posts.index') }}" method="GET" id="filter-form">
            <div class="row filter-row">
                <div class="flex-260">
                    <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control input-sm"
                           placeholder="Cari judul, ringkasan, isi, sumber, atau URL...">
                </div>
                <div class="px-4">
                    <select name="kategori_id" class="form-control input-sm w-auto minw-150">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" @selected($filters['kategori_id'] === (string) $k->id)>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="px-4">
                    <select name="status_id" class="form-control input-sm w-auto minw-130">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $s)
                            <option value="{{ $s->id }}" @selected($filters['status_id'] === (string) $s->id)>
                                {{ ucfirst($s->nama_status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="px-4">
                    <button type="submit" class="btn btn-primary btn-flat btn-sm">
                        <i class="fa fa-search"></i> Terapkan
                    </button>
                </div>
                @if ($adaFilter)
                    <div class="px-4">
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-default btn-flat btn-sm">
                            <i class="fa fa-times"></i> Reset
                        </a>
                    </div>
                @endif
            </div>
        </form>

        @if ($adaFilter)
            <div class="mt-10 fs-12">
                <span class="muted mr-6">Filter aktif:</span>
                @if ($filters['q'] !== '')
                    <a href="{{ $hapusFilter('q') }}" class="label label-info" title="Hapus filter ini">
                        &ldquo;{{ Html::excerpt($filters['q'], 24) }}&rdquo; <i class="fa fa-times"></i>
                    </a>
                @endif
                @if ($filters['kategori_id'] !== '')
                    <a href="{{ $hapusFilter('kategori_id') }}" class="label label-primary" title="Hapus filter ini">
                        {{ $namaKategori($filters['kategori_id']) ?: 'Kategori #'.$filters['kategori_id'] }} <i class="fa fa-times"></i>
                    </a>
                @endif
                @if ($filters['status_id'] !== '')
                    <a href="{{ $hapusFilter('status_id') }}" class="label label-warning" title="Hapus filter ini">
                        {{ ucfirst($namaStatus($filters['status_id']) ?: 'Status #'.$filters['status_id']) }} <i class="fa fa-times"></i>
                    </a>
                @endif
            </div>
        @endif
    </div>

    @if ($posts->total() > 0)
        <div class="info-daftar dalam">
            Menampilkan {{ $posts->firstItem() }}&ndash;{{ $posts->lastItem() }} dari
            {{ number_format($posts->total()) }} berita
        </div>
    @endif

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover tabel-berita">
                <thead>
                    <tr>
                        <th>no</th>
                        <th class="t-align-c">Action</th>
                        <th>Bahasa</th>
                        <th>Judul</th>
                        <th>URL</th>
                        <th class="t-align-c">Status</th>
                        <th>Kategori</th>
                        <th class="t-align-c">Duration</th>
                        <th>Publish ke<br>Server</th>
                        <th class="t-align-c">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        @php
                            $statusNama = $post->status->nama_status ?? '';
                            $w = Html::waktu($post->created_at);
                            $bhs = Post::BAHASA_SINGKAT[(string) $post->bahasa] ?? $post->bahasa;
                            $server = Post::JENIS_SERVER[(string) $post->jenis_server] ?? '-';
                        @endphp
                        <tr>
                            <td class="nomor">{{ $posts->firstItem() + $loop->index }}</td>
                            <td class="t-align-c">
                                <div class="dropdown dropdown-aksi d-ib">
                                    <button type="button" class="btn btn-default btn-sm btn-flat dropdown-toggle"
                                            data-dropdown title="Aksi berita">
                                        Aksi <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li class="catatan">Aksi Berita</li>
                                        <li>
                                            <a href="{{ route('admin.posts.show', $post->id) }}" title="Lihat isi berita">
                                                <i class="fa fa-eye"></i> Lihat isi
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.posts.edit', $post->id) }}" title="Ubah berita ini">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ $urlBerita($post) }}" target="_blank" rel="noopener"
                                               title="Buka halaman berita di portal">
                                                <i class="fa fa-external-link"></i> Buka di portal
                                            </a>
                                        </li>
                                        <li class="divider"></li>
                                        <li>
                                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus berita &quot;{{ addslashes(Html::excerpt($post->judul, 50)) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="teks-hapus" title="Hapus berita ini">
                                                    <i class="fa fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td>{{ $bhs ?: '-' }}</td>
                            <td class="judul-berita">
                                <a href="{{ route('admin.posts.show', $post->id) }}" class="t-strong">
                                    {{ Html::excerpt($post->judul, 90) }}
                                </a>
                            </td>
                            <td>
                                @if (filled($post->url))
                                    <a href="{{ $urlBerita($post) }}" target="_blank" rel="noopener"
                                       class="t-url"
                                       title="{{ $urlBerita($post) }}">
                                        <i class="fa fa-external-link"></i> {{ $urlBerita($post) }}
                                    </a>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td class="t-align-c">
                                @if ($statusNama === 'publish')
                                    <span class="label label-success">Publish</span>
                                @elseif ($statusNama === 'draft')
                                    <span class="label label-warning">Draft</span>
                                @elseif ($statusNama)
                                    <span class="label label-default">{{ ucfirst($statusNama) }}</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($post->kategori)
                                    <span class="label label-primary label-kategori">{{ $post->kategori->nama_kategori }}</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td class="t-align-c">
                                @if ($post->duration)
                                    {{ date('d M Y', strtotime($post->duration)) }}
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>{{ $server ?: '-' }}</td>
                            <td class="waktu" title="{{ $w['relatif'] }}">{{ $w['absolut'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa {{ $adaFilter ? 'fa-search' : 'fa-file-text-o' }}"></i></div>
                                    <p>{{ $adaFilter ? 'Tidak ada berita yang cocok' : 'Belum ada berita' }}</p>
                                    <span>
                                        @if ($adaFilter)
                                            Coba longgarkan kata kunci atau hapus salah satu filter di atas.
                                        @else
                                            Buat berita pertama Anda dari tombol "Tambah Berita".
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

    @if ($posts->hasPages())
        <div class="box-footer clearfix small">
            <div class="pull-right mt-4">
                {{ $posts->links() }}
            </div>
        </div>
    @endif
</div>
        </section>
@endsection

@section('scripts')
    <script>
        (function () {
            var form = document.getElementById('filter-form');
            if (form) {
                form.addEventListener('submit', function () {
                    var q = form.querySelector('input[name="q"]');
                    if (q) {
                        q.setAttribute('autocomplete', 'off');
                    }
                });
            }
        })();
    </script>
    @include('admin.partials.dropdown-script')
@endsection