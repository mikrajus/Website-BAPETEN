@extends('admin.layout')

@section('title', 'Kontrol Panel · Route')

@section('content')
    <x-admin.page-header title="Kontrol Panel" active="Route" />

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-road"></i> Daftar Route Aplikasi Laravel</h3>
                <div class="box-tools">
                    <span class="label label-primary">{{ $routes->count() }} route terdaftar</span>
                </div>
            </div>
            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="w-100">Method</th>
                                <th>URI</th>
                                <th>Nama Route</th>
                                <th>Action / Controller</th>
                                <th>Middleware</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($routes as $r)
                                <tr>
                                    <td><span class="label label-default">{{ $r['methods'] }}</span></td>
                                    <td><code>/{{ ltrim($r['uri'], '/') }}</code></td>
                                    <td>{{ $r['name'] }}</td>
                                    <td><small>{{ $r['action'] }}</small></td>
                                    <td><small class="muted">{{ $r['middleware'] ?: '-' }}</small></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
