@use('App\Support\MediaUrl')
@extends('admin.layout')

@section('title', 'Detail Menu Utama')

@section('content')
        <x-admin.page-header
            title="Detail Menu Utama"
            parent="Menu Utama"
            parent-route="admin.main-menu.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-bars"></i> Detail Menu Utama <small class="t-sub">#{{ $mainMenu->id }}</small></h3>
        <div class="box-tools">
            <div class="baris-flex">
                <a href="{{ route('admin.main-menu.edit', $mainMenu->id) }}" class="btn btn-primary btn-sm btn-flat"
                   title="Update this menu">
                    <i class="fa fa-pencil"></i> Update
                </a>
                <form class="d-ib m-0" action="{{ route('admin.main-menu.destroy', $mainMenu->id) }}" method="POST"
                      onsubmit="return confirm('Hapus menu &quot;{{ addslashes($mainMenu->nama) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Delete this menu">
                        <i class="fa fa-trash"></i> Delete
                    </button>
                </form>
                <a href="{{ route('admin.main-menu.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    @php
        $parent = $mainMenu->parent;
        $iconUrl = $mainMenu->icon ? MediaUrl::src($mainMenu->icon, 'main_menu') : null;
    @endphp

    <div class="box-body">
        <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th class="w-170">ID</th>
                    <td><code>{{ $mainMenu->id }}</code></td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td class="t-strong">{{ $mainMenu->nama !== '' ? $mainMenu->nama : '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Inggris</th>
                    <td>{{ $mainMenu->nama_en !== '' ? $mainMenu->nama_en : '-' }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td>{{ $mainMenu->slug !== '' ? $mainMenu->slug : '-' }}</td>
                </tr>
                <tr>
                    <th>Url</th>
                    <td>{{ $mainMenu->url !== '' && $mainMenu->url !== null ? $mainMenu->url : '-' }}</td>
                </tr>
                <tr>
                    <th>Parent</th>
                    <td>
                        @if ($parent)
                            <a href="{{ route('admin.main-menu.show', $parent->id) }}">
                                <i class="fa fa-list-ul"></i> {{ $parent->nama }} <span class="t-sub">#{{ $parent->id }}</span>
                            </a>
                        @else
                            <span class="t-sub">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Urutan</th>
                    <td><code>{{ $mainMenu->order }}</code></td>
                </tr>
                <tr>
                    <th>Warna Background</th>
                    <td>
                        @if ($mainMenu->color !== '' && $mainMenu->color !== null)
                            <span style="display:inline-block; width:16px; height:16px; border:1px solid #ddd; border-radius:2px; vertical-align:middle;
                                       background:{{ $mainMenu->color }};"></span>
                            <code class="ml-6">{{ $mainMenu->color }}</code>
                        @else
                            <span class="t-sub">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Icon</th>
                    <td>
                        @if ($mainMenu->icon !== '' && $mainMenu->icon !== null)
                            <code>{{ $mainMenu->icon }}</code>
                            @if ($iconUrl)
                                <img class="h-28 w-auto ml-8" src="{{ $iconUrl }}" alt="icon">
                            @endif
                        @else
                            <span class="t-sub">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Status Aktif</th>
                    <td>
                        @if ((int) $mainMenu->status === 1)
                            <span class="label label-success">Aktif</span>
                        @else
                            <span class="label label-default">Nonaktif</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>
        </section>
@endsection
