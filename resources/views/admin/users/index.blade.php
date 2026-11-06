@extends('admin.layout')

@section('title', 'Manajemen User')

@section('content')
    <x-admin.page-header title="Manajemen User" />

    <section class="content">

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-user"></i> Daftar User</h3>
                <div class="box-tools">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-success btn-sm btn-flat">
                        <i class="fa fa-plus"></i> Tambah User
                    </a>
                </div>
            </div>

            <div class="box-header with-border py-4">
                <form method="GET" class="clearfix m-0">
                    <div class="form-group inline mt-6">
                        <input type="text" name="q" value="{{ old('q', $q ?? '') }}" class="form-control input-sm w-260"
                            placeholder="Cari username / email...">
                        <button type="submit" class="btn btn-sm btn-flat btn-primary"><i class="fa fa-search"></i>
                            Cari</button>
                    </div>
                </form>
            </div>

            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="w-60">#</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th class="w-100">Status</th>
                                <th class="w-140">Hak Akses</th>
                                <th class="w-160">Created At</th>
                                <th class="w-160">Last Login</th>
                                <th class="w-190">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $u)
                                @php
                                    $roles = $roleMap[(string) $u->id] ?? [];
                                    $waktuBuat = \App\Support\Html::waktu($u->created_at);
                                    $waktuLogin = \App\Support\Html::waktu($u->last_login);
                                    $isSedangVirtual = session()->has('impersonator_id') && (int) $u->id === (int) auth()->id();
                                    $isAkunSuperadminAsli = session()->has('impersonator_id') && (int) $u->id === (int) session('impersonator_id');
                                @endphp
                                <tr class="{{ $isSedangVirtual ? 'row-virtual-active' : '' }}">
                                    <td><code>#{{ $u->id }}</code></td>
                                    <td class="t-strong">
                                        {{ $u->username }}
                                        @if ($isSedangVirtual)
                                            <span class="label label-warning" style="margin-left:6px;">
                                                <i class="fa fa-user"></i> Sedang Virtual Login
                                            </span>
                                        @elseif ($isAkunSuperadminAsli)
                                            <span class="label label-info" style="margin-left:6px;">
                                                <i class="fa fa-shield"></i> Akun Superadmin Anda
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $u->email ?: '-' }}</td>
                                    <td>
                                        @if ((int) $u->status === 10)
                                            <span class="label label-success">Aktif</span>
                                        @else
                                            <span class="label label-default">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        @forelse ($roles as $role)
                                            <span class="label label-primary">{{ $role }}</span>
                                        @empty
                                            <span class="muted">-</span>
                                        @endforelse
                                    </td>
                                    <td class="waktu" title="{{ $waktuBuat['relatif'] }}">{{ $waktuBuat['absolut'] }}</td>
                                    <td class="waktu" title="{{ $waktuLogin['relatif'] }}">{{ $waktuLogin['absolut'] }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-info btn-xs btn-flat">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        @if ($isSedangVirtual)
                                            <form class="d-inline" action="{{ route('admin.impersonate.leave') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-xs btn-flat" title="Akhiri Virtual Login dan kembali ke akun Superadmin">
                                                    <i class="fa fa-undo"></i> Akhiri Virtual
                                                </button>
                                            </form>
                                        @elseif ((int) $u->id !== (int) auth()->id() && ! $isAkunSuperadminAsli)
                                            <form class="d-inline" action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-xs btn-flat"><i class="fa fa-trash"></i> Hapus</button>
                                            </form>
                                        @endif
                                        @if(! session()->has('impersonator_id') && Auth::check() && method_exists(Auth::user(), 'isSuperAdmin') && Auth::user()->isSuperAdmin() && $u->id != Auth::id() && (int)$u->status == 10)
                                            <button type="button" class="btn btn-warning btn-xs btn-flat" onclick="event.preventDefault(); var pwd=prompt('Konfirmasi password akun Anda (Superadmin):'); if(pwd===null||pwd.trim()==='')return; var f=document.getElementById('impersonate-{{ $u->id }}'); var inp=document.getElementById('imp-pass-{{ $u->id }}'); if(!f||!inp)return; inp.value=pwd; if(confirm('Yakin ingin login sebagai {{ addslashes($u->username) }}?')){ f.submit(); }">
                                                <i class="fa fa-user"></i> Virtual Login
                                            </button>
                                            <form id="impersonate-{{ $u->id }}" action="{{ route('admin.users.impersonate', $u->id) }}" method="POST" style="display:none;">
                                                @csrf
                                                <input type="hidden" name="current_password" id="imp-pass-{{ $u->id }}">
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty">
                                            <div class="empty-ico"><i class="fa fa-user"></i></div>
                                            <p>Tidak ada user ditemukan</p>
                                            <span>Ubah kata kunci pencarian atau tambah user baru.</span>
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