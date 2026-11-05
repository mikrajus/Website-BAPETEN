@use('App\Support\Html')
@use('Illuminate\Support\Arr')
@extends('admin.layout')

@section('title', 'Komentar Berita')

@section('content')
    @php
        $BATAS_ISI = 280;

        $hapusFilter = fn(string $key) => route('admin.post-komentar.index', Arr::except(request()->query(), [$key, 'page']));
        $adaPencarian = $q !== '' || $postId > 0;
    @endphp

    <x-admin.page-header title="Komentar Berita" />

    <section class="content">

        @if ($beritas->total() > 0)
            <div class="info-daftar">
                Menampilkan {{ $beritas->firstItem() ?? 0 }}&ndash;{{ $beritas->lastItem() ?? 0 }} dari
                {{ $beritas->total() }} berita &middot; satu grup = satu berita, {{ $perGrup }} komentar terbaru per grup
            </div>
        @endif

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-comments"></i> Komentar per Berita</h3>
            </div>

            <form method="GET" action="{{ route('admin.post-komentar.index') }}" class="box-header with-border py-10"
               >
                <div class="baris-flex-end">
                    <div class="flex-240">
                        <label class="control-label fs-12" for="q">Cari komentar</label>
                        <input type="search" id="q" name="q" class="form-control" value="{{ $q }}"
                            placeholder="Nama, email, isi, judul berita, atau no. komentar&hellip;">
                    </div>
                    @if ($postId > 0)
                        <input type="hidden" name="post_id" value="{{ $postId }}">
                    @endif
                    <div class="flex-none">
                        <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-search"></i> Cari</button>
                        <a href="{{ route('admin.post-komentar.index') }}" class="btn btn-default btn-flat">Reset</a>
                    </div>
                </div>
            </form>

            @if ($adaPencarian)
                <div class="box-header with-border bar-filter">
                    <span class="form-hint d-inline mr-6">Pencarian aktif:</span>
                    @if ($q !== '')
                        <a href="{{ $hapusFilter('q') }}" class="label label-primary" title="Klik untuk buang pencarian ini">&times;
                            Cari: &ldquo;{{ $q }}&rdquo;</a>
                    @endif
                    @if ($postId > 0)
                        <a href="{{ $hapusFilter('post_id') }}" class="label label-default"
                            title="Klik untuk buang filter ini">&times; Filter berita</a>
                    @endif
                    <a href="{{ route('admin.post-komentar.index') }}" class="btn btn-xs btn-default btn-flat">Reset semua</a>
                </div>
            @endif

            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover table-komentar">
                        <thead>
                            <tr>
                                <th class="w-60 t-align-c">No</th>
                                <th class="col-berita">Berita</th>
                                <th>Komentar</th>
                            </tr>
                        </thead>

                        @forelse ($grup as $idPost)
                            @php
                                $list = $komentars->get($idPost);
                                $post = $list->first()?->post;
                                $jml = $jumlah->get($idPost);
                                $nTampil = $list->count();
                                $nCocok = $jml ? (int) $jml->total : $nTampil;
                                $nPending = $jml ? (int) $jml->pending : $list->where('approved', '0')->count();
                                $nKosong = $jml ? (int) $jml->kosong : $list->filter(fn($c) => blank($c->konten))->count();
                                $waktu = $post ? Html::waktu($post->tgl_tayang) : null;
                            @endphp

                            {{-- Satu <tbody> = satu berita. Kolom urutan dan Berita di kiri,
                                 kolom Komentar berisi daftar komentar berita tersebut:
                                 status · nama · isi · waktu · total balasan · aksi.
                                 Baris kosong di atas tiap grup kecuali yang pertama
                                 supaya tiap berita terpisah jelas. --}}
                            <tbody data-grup="{{ $idPost }}">
                                @unless ($loop->first)
                                    <tr class="grup-jarak">
                                        <td colspan="3"></td>
                                    </tr>
                                @endunless

                                <tr class="grup-komentar">
                                    <td class="grup-id">{{ $beritas->firstItem() + $loop->index }}</td>

                                    <td class="grup-judul-sel">
                                        <span
                                            class="grup-judul">{{ Html::excerpt($post->judul ?? 'Berita tidak ditemukan', 170) }}</span>

                                        @if ($nCocok > $perGrup)
                                            <span class="label label-info"
                                                title="Menampilkan {{ $perGrup }} komentar terbaru dari {{ $nCocok }}">
                                                {{ number_format($nCocok) }} komentar
                                            </span>
                                        @else
                                            <span class="label label-info">{{ number_format($nCocok) }} komentar</span>
                                        @endif
                                        @if ($nPending > 0)
                                            <span class="label label-warning">{{ number_format($nPending) }} pending</span>
                                        @endif
                                        @if ($nKosong > 0)
                                            <span class="label label-danger"
                                                title="Komentar yang dikirim tanpa teks">{{ number_format($nKosong) }} tanpa
                                                isi</span>
                                        @endif
                                        @if ($nCocok > $nTampil)
                                            <span class="label label-primary"
                                                title="Ada komentar lain yang tidak dimuat di halaman ini">
                                                tampil {{ $nTampil }} dari {{ number_format($nCocok) }}
                                            </span>
                                        @endif

                                        <div class="grup-meta">
                                            Kategori: {{ optional($post?->kategori)->nama_kategori ?? '-' }}
                                            &middot; Tayang: {{ $waktu['absolut'] ?? '-' }}
                                            &middot; Komentar terakhir:
                                            {{ Html::waktu($list->last()?->created_at)['relatif'] }}
                                        </div>

                                        <span class="grup-aksi">
                                            @if ($post)
                                                <a href="{{ route('admin.posts.show', $post->id) }}"
                                                    class="btn btn-info btn-sm btn-flat" title="Buka detail berita ini">
                                                    <i class="fa fa-file-text-o"></i> Buka Berita
                                                </a>
                                            @endif
                                        </span>
                                    </td>

                                    <td class="grup-komentar-sel">
                                        <div class="grup-isi">
                                            <div class="komentar-header">
                                                <span class="kh-status">Status</span>
                                                <span class="kh-nama">Nama Pengirim</span>
                                                <span class="kh-isi">Isi Komentar</span>
                                                <span class="kh-waktu">Waktu</span>
                                                <span class="kh-balasan">Total Balasan</span>
                                                <span class="kh-aksi">Aksi</span>
                                            </div>
                                            <div class="komentar-list">
                                            @foreach ($list as $k)
                                                @php
                                                    $isi = Html::plain($k->konten);
                                                    $panjang = mb_strlen($isi);
                                                    $potong = $panjang > $BATAS_ISI;
                                                    $w = Html::waktu($k->created_at);
                                                    $nBalasan = (int) ($balasan->get($k->id, 0));
                                                @endphp
                                                <div class="komentar-item" data-id="{{ $k->id }}">
                                                    <span class="komentar-status">
                                                        @if ((string) $k->approved === '1')
                                                            <span class="label label-success"
                                                                title="Komentar ini sudah disetujui">Disetujui</span>
                                                        @else
                                                            <span class="label label-warning"
                                                                title="Komentar ini belum disetujui">Pending</span>
                                                        @endif
                                                    </span>

                                                    <span class="komentar-nama">
                                                        {{ $k->author ?: '(tanpa nama)' }}
                                                        @if ($k->author_email)
                                                            <span class="email">{{ $k->author_email }}</span>
                                                        @endif
                                                        @if ((int) $k->parent > 0)
                                                            <span class="label label-default"
                                                                title="Balasan admin">Balasan</span>
                                                        @endif
                                                    </span>

                                                    <div class="komentar-isi">
                                                        @if ($isi === '')
                                                            <span class="isi-kosong"><i class="fa fa-exclamation-triangle"></i>
                                                                Komentar dikirim tanpa teks</span>
                                                        @else
                                                            <span class="isi-ringkas">{{ Html::excerpt($isi, $BATAS_ISI, '') }}</span>
                                                            @if ($potong)
                                                                <div class="isi-potong isi-penuh">{{ $isi }}</div>
                                                                <button type="button" class="buka-isi">
                                                                    <i class="fa fa-angle-double-down"></i>
                                                                    Lihat {{ number_format($panjang - $BATAS_ISI) }} karakter
                                                                    lainnya
                                                                </button>
                                                            @endif
                                                        @endif
                                                    </div>

                                                    <span class="komentar-waktu" title="{{ $w['relatif'] }}">
                                                        {{ $w['absolut'] }}
                                                    </span>

                                                    <span class="komentar-balasan @if ($nBalasan === 0) kosong @endif"
                                                        title="Jumlah balasan untuk komentar ini">
                                                        {{ $nBalasan }} balasan
                                                    </span>

                                                    <span class="komentar-aksi">
                                                        <div class="dropdown dropdown-aksi">
                                                            <button type="button"
                                                                class="btn btn-default btn-sm btn-flat dropdown-toggle"
                                                                data-dropdown title="Aksi komentar">
                                                                Aksi <span class="caret"></span>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li class="catatan">Aksi Komentar</li>
                                                                <li>
                                                                    <a href="{{ route('admin.post-komentar.show', $k->id) }}"
                                                                        title="Lihat detail komentar ini">
                                                                        <i class="fa fa-eye"></i> Lihat
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="{{ route('admin.post-komentar.edit', $k->id) }}"
                                                                        title="Ubah pengirim atau isi komentar ini">
                                                                        <i class="fa fa-pencil"></i> Edit
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="{{ route('admin.post-komentar.balas', $k->id) }}"
                                                                        title="Balas komentar ini">
                                                                        <i class="fa fa-reply"></i> Balas
                                                                    </a>
                                                                </li>
                                                                <li class="divider"></li>
                                                                <li>
                                                                    <form
                                                                        action="{{ route('admin.post-komentar.destroy', $k->id) }}"
                                                                        method="POST"
                                                                        onsubmit="return confirm('Hapus komentar dari &quot;{{ addslashes($k->author ?: 'tanpa nama') }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="teks-hapus"
                                                                            title="Hapus komentar ini">
                                                                            <i class="fa fa-trash"></i> Hapus
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </span>
                                                </div>
                                            @endforeach
                                            </div>

                                            @if ($nCocok > $nTampil)
                                                <div class="grup-opsi">
                                                    <a href="{{ route('admin.post-komentar.berita', $idPost) }}"
                                                        class="btn btn-default btn-sm btn-flat">
                                                        <i class="fa fa-list"></i>
                                                        Kelola {{ number_format($nCocok - $nTampil) }} komentar lainnya
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </tbody>

                        @empty
                            <tbody>
                                <tr>
                                    <td colspan="3">
                                        <div class="empty">
                                            <div class="empty-ico"><i class="fa fa-comments"></i></div>
                                            <p>{{ $adaPencarian ? 'Tidak ada komentar yang cocok' : 'Belum ada komentar' }}</p>
                                            <span>
                                                @if ($adaPencarian)
                                                    Coba kata kunci lain.
                                                @else
                                                    Komentar dari pengunjung akan muncul di sini.
                                                @endif
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        @endforelse
                    </table>
                </div>
            </div>

            <div class="box-footer clearfix small">
                <div class="pull-right mt-n6">
                    {{ $beritas->links() }}
                </div>
            </div>
        </div>
    </section>

    @include('admin.post-komentar._script')
    @include('admin.partials.dropdown-script')
@endsection