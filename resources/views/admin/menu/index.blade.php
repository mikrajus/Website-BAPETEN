@extends('admin.layout')

@section('title', 'Menu')

@section('content')
        @php
            $q = $q ?? '';
            $activeTab = 'frontends';
            if ($q !== '' && $frontends->total() === 0) {
                if ($backends->total() > 0) {
                    $activeTab = 'backends';
                } elseif ($rssMenus->total() > 0) {
                    $activeTab = 'rssMenus';
                }
            }
        @endphp
        <x-admin.page-header title="Menu" />

        <section class="content">

<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-bars"></i> Kelola Menu</h3>
        <div class="box-tools">
            <a href="{{ route('admin.menu.create') }}" class="btn btn-success btn-flat btn-sm">
                <i class="fa fa-plus"></i> Tambah Menu
            </a>
        </div>
    </div>

    <div class="box-header with-border">
        <form action="{{ route('admin.menu.index') }}" method="GET">
            <div class="baris-flex-end">
                <div class="flex-240">
                    <label class="control-label fs-12" for="q">Cari menu</label>
                    <input type="search" id="q" name="q" class="form-control" value="{{ $q }}"
                        placeholder="ID (#52), nama, nama Inggris, route, atau induk&hellip;">
                </div>
                <div class="flex-none">
                    <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-search"></i> Cari</button>
                    <a href="{{ route('admin.menu.index') }}" class="btn btn-default btn-flat">Reset</a>
                </div>
            </div>
        </form>
    </div>

    @if ($q !== '')
        <div class="box-header with-border bar-filter">
            <span class="form-hint d-inline mr-6">Pencarian aktif:</span>
            <a href="{{ route('admin.menu.index') }}" class="label label-primary"
                title="Klik untuk buang pencarian ini">&times; Cari: &ldquo;{{ $q }}&rdquo;</a>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-md-4">
        <a href="#kotak-frontends" class="small-box bg-aqua kartu-tab {{ $activeTab === 'frontends' ? 'pilih' : '' }}" data-target="kotak-frontends" role="button">
            <div class="inner">
                <h3>{{ $frontends->total() }}</h3>
                <p>Menu Frontend (type=2)</p>
            </div>
            <div class="icon"><i class="fa fa-globe"></i></div>
            <span class="small-box-footer">Lihat Menu<i class="fa fa-arrow-circle-right"></i></span>
        </a>
    </div>
    <div class="col-md-4">
        <a href="#kotak-backends" class="small-box bg-navy kartu-tab {{ $activeTab === 'backends' ? 'pilih' : '' }}" data-target="kotak-backends" role="button">
            <div class="inner">
                <h3>{{ $backends->total() }}</h3>
                <p>Menu Backend (type=1)</p>
            </div>
            <div class="icon"><i class="fa fa-cogs"></i></div>
            <span class="small-box-footer">Lihat Menu<i class="fa fa-arrow-circle-right"></i></span>
        </a>
    </div>
    <div class="col-md-4">
        <a href="#kotak-rssMenus" class="small-box bg-orange kartu-tab {{ $activeTab === 'rssMenus' ? 'pilih' : '' }}" data-target="kotak-rssMenus" role="button">
            <div class="inner">
                <h3>{{ $rssMenus->total() }}</h3>
                <p>RSS (type=3)</p>
            </div>
            <div class="icon"><i class="fa fa-rss"></i></div>
            <span class="small-box-footer">Lihat Menu<i class="fa fa-arrow-circle-right"></i></span>
        </a>
    </div>
</div>

@foreach ([['Frontend', 'frontends', 'fa-globe', 'bg-aqua', 'Menu yang tampil pada situs publik (website).'], ['Backend', 'backends', 'fa-cogs', 'bg-navy', 'Menu pada halaman admin / backend.'], ['RSS', 'rssMenus', 'fa-rss', 'bg-orange', 'Menu / tautan berlangganan RSS.']] as $g)
<div class="box box-primary kotak-menu" id="kotak-{{ $g[1] }}" style="{{ $g[1] === $activeTab ? '' : 'display:none;' }}">
    <div class="box-header with-border">
        <h3 class="box-title">
            <span class="bulat {{ $g[3] }}"><i class="fa {{ $g[2] }}"></i></span>
            {{ $g[0] }}
            <span class="label label-primary">{{ ${$g[1]}->total() }}</span>
        </h3>
        <div class="box-tools">
            <button type="button" class="btn btn-box-tool" data-lipat title="Lipat / buka daftar">
                <i class="fa fa-minus"></i>
            </button>
        </div>
    </div>
    <p class="deskripsi"><i class="fa {{ $g[2] }}"></i> {{ $g[4] }}</p>
    <div class="info-daftar dalam isi-kotak">
        Menampilkan {{ ${$g[1]}->firstItem() ?? 0 }}–{{ ${$g[1]}->lastItem() ?? 0 }} dari {{ number_format(${$g[1]}->total()) }} data
    </div>
    <div class="box-body no-padding isi-kotak">
        <div class="table-responsive">
            @include('admin.menu._tabel', ['items' => ${$g[1]}])
        </div>
    </div>
    <div class="box-footer small isi-kotak">
        <div class="pull-right mt-n6">
            {{ ${$g[1]}->links() }}
        </div>
        <div class="clear-both"></div>
    </div>
</div>
@endforeach

<div class="row">
    <div class="col-md-12">
        <div class="callout callout-info mb-0">
            <h4 class="mt-0"><i class="fa fa-info-circle"></i> Info Menu</h4>
            Menu dikelompokkan berdasarkan tipe di tabel <code>menu</code>: <strong>Frontend</strong> (type=2),
            <strong>Backend</strong> (type=1), dan <strong>RSS</strong> (type=3). Klik kartu di atas untuk menukar tabel.
        </div>
    </div>
</div>
        </section>

        @include('admin.partials.dropdown-script')
@endsection

@section('scripts')
<script>
(function () {
    var kartu = document.querySelectorAll('.kartu-tab');
    var kotak = document.querySelectorAll('.kotak-menu');

    function tampilkan(id, elKartu) {
        Array.prototype.forEach.call(kotak, function (k) {
            k.style.display = (k.id === id) ? '' : 'none';
        });
        Array.prototype.forEach.call(kartu, function (k) {
            k.classList.toggle('pilih', k === elKartu);
        });
        var target = document.getElementById(id);
        if (target) { window.scrollTo({ top: target.getBoundingClientRect().top + window.pageYOffset - 70, behavior: 'smooth' }); }
    }

    Array.prototype.forEach.call(kartu, function (k) {
        k.addEventListener('click', function (e) {
            e.preventDefault();
            tampilkan(this.getAttribute('data-target'), this);
        });
    });

    var lipat = document.querySelectorAll('[data-lipat]');
    Array.prototype.forEach.call(lipat, function (btn) {
        var box = btn.closest('.kotak-menu');
        btn.addEventListener('click', function () {
            var daftar = box.querySelectorAll('.isi-kotak');
            var terlipat = box.classList.contains('terlipat');
            Array.prototype.forEach.call(daftar, function (el) {
                el.style.display = terlipat ? '' : 'none';
            });
            box.classList.toggle('terlipat');
            var ic = btn.querySelector('i');
            if (ic) { ic.className = terlipat ? 'fa fa-minus' : 'fa fa-plus'; }
        });
    });
})();
</script>
@endsection