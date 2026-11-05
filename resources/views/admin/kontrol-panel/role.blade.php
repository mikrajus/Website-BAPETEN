@extends('admin.layout')

@section('title', 'Kontrol Panel · Role')

@section('content')
    <x-admin.page-header title="Kontrol Panel" active="Role" />

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-user-secret"></i> Daftar Role (<code>auth_item</code> · type 1)</h3>
                <div class="box-tools">
                    <span class="label label-primary">{{ $roles->count() }} role</span>
                </div>
            </div>
            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="w-190">Nama Role</th>
                                <th>Deskripsi</th>
                                <th>Rule Name</th>
                                <th>Hak Akses / Child Item</th>
                                <th class="w-160">Updated At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                @php
                                    $children = $childrenMap[$role->name] ?? [];
                                    $waktu = \App\Support\Html::waktu($role->updated_at ?? $role->created_at);
                                @endphp
                                <tr>
                                    <td class="t-strong"><span class="label label-primary">{{ $role->name }}</span></td>
                                    <td>{{ $role->description ?: '-' }}</td>
                                    <td><code>{{ $role->rule_name ?: '-' }}</code></td>
                                    <td>
                                        @forelse (array_slice($children, 0, 8) as $child)
                                            <code>{{ $child }}</code>
                                        @empty
                                            <span class="muted">-</span>
                                        @endforelse
                                        @if (count($children) > 8)
                                            <span class="label label-default">+{{ count($children) - 8 }} lainnya</span>
                                        @endif
                                    </td>
                                    <td class="waktu" title="{{ $waktu['relatif'] }}">{{ $waktu['absolut'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty">
                                            <div class="empty-ico"><i class="fa fa-user-secret"></i></div>
                                            <p>Belum ada data role</p>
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
