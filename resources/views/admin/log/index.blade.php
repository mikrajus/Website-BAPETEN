@extends('admin.layout')

@section('title', 'Log Pengunjung')

@section('content')
        <x-admin.page-header title="Log Pengunjung" />

        <section class="content">
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-bar-chart"></i> Daftar Log Pengunjung</h3>
    </div>

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-70">ID</th>
                        <th>User</th>
                        <th class="w-150">IP Address</th>
                        <th>Browser</th>
                        <th>Halaman</th>
                        <th class="w-180">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $l)
                        <tr>
                            <td><code>#{{ $l->id }}</code></td>
                            <td class="t-strong">{{ $l->username ?: '-' }}</td>
                            <td><code>{{ $l->ip_address ?: '-' }}</code></td>
                            <td>
                                <div class="t-sub">{{ Str::limit($l->browser, 45) }}</div>
                            </td>
                            <td>
                                <div class="t-sub">{{ Str::limit($l->page, 60) }}</div>
                            </td>
                            <td>{{ $l->created_at ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-bar-chart"></i></div>
                                    <p>Tidak ada log pengunjung</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer small">
        <span class="pull-left muted-12">
            Menampilkan {{ $logs->firstItem() ?? 0 }}&ndash;{{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} data
        </span>
        <div class="pull-right mt-n6">
            {{ $logs->links() }}
        </div>
    </div>
</div>
        </section>
@endsection