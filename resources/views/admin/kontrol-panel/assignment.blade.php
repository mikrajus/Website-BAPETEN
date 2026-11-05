@extends('admin.layout')

@section('title', 'Kontrol Panel · Assignment')

@section('content')
    <x-admin.page-header title="Kontrol Panel" active="Assignment" />

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-link"></i> Daftar Assignment Role ke User (<code>auth_assignment</code>)</h3>
                <div class="box-tools">
                    <span class="label label-primary">{{ $assignments->count() }} assignment</span>
                </div>
            </div>
            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="w-100">User ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th class="w-140">Role</th>
                                <th class="w-100">Status User</th>
                                <th class="w-160">Assigned At</th>
                                <th class="w-100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($assignments as $a)
                                @php
                                    $waktu = \App\Support\Html::waktu($a->created_at);
                                @endphp
                                <tr>
                                    <td><code>#{{ $a->user_id }}</code></td>
                                    <td class="t-strong">{{ $a->username ?? '(User terhapus)' }}</td>
                                    <td>{{ $a->email ?: '-' }}</td>
                                    <td><span class="label label-primary">{{ $a->item_name }}</span></td>
                                    <td>
                                        @if ((int) ($a->status ?? 0) === 10)
                                            <span class="label label-success">Aktif</span>
                                        @else
                                            <span class="label label-default">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="waktu" title="{{ $waktu['relatif'] }}">{{ $waktu['absolut'] }}</td>
                                    <td>
                                        @if ($a->username)
                                            <a href="{{ route('admin.users.edit', $a->user_id) }}" class="btn btn-info btn-xs btn-flat">
                                                <i class="fa fa-pencil"></i> Ubah Role
                                            </a>
                                        @else
                                            <span class="muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty">
                                            <div class="empty-ico"><i class="fa fa-link"></i></div>
                                            <p>Belum ada data assignment</p>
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
