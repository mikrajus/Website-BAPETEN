@extends('layouts.admin')

@section('title', 'Routes · Admin')

@section('content')
    <section class="content-header">
        <h1>Routes</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
            <li>Admin</li>
            <li class="active">Routes</li>
        </ol>
    </section>

    <section class="content">
        <x-admin.box title="Routes"
            data-dual-listbox
            data-assign-url="{{ route('admin.kontrol-panel.route.assign') }}"
            data-remove-url="{{ route('admin.kontrol-panel.route.remove') }}"
            data-create-url="{{ route('admin.kontrol-panel.route.create') }}"
            data-refresh-url="{{ route('admin.kontrol-panel.route.refresh') }}"
            data-payload-key="routes">

            {{-- Form tambah route baru --}}
            <div class="route-add-bar">
                <input type="text" id="route-new" class="form-control" placeholder="New route(s)" autocomplete="off">
                <button type="button" id="btn-add-route" class="btn btn-success">Add</button>
            </div>

            {{-- Dual listbox: Available Routes (kiri) & Assigned Routes (kanan) --}}
            <div class="dual-listbox">
                <div class="dual-listbox-col">
                    <div class="dual-listbox-search with-addon">
                        <input type="text" id="search-available" class="form-control" placeholder="Search for available" autocomplete="off">
                        <button type="button" id="btn-refresh" class="btn-addon" title="Refresh">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </div>
                    <select multiple size="20" id="list-available" class="form-control dual-listbox-select">
                        @foreach ($available as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="dual-listbox-actions">
                    <button type="button" id="btn-assign" class="btn btn-success btn-transfer" title="Assign">
                        &gt;&gt;
                    </button>
                    <button type="button" id="btn-remove" class="btn btn-danger btn-transfer" title="Remove">
                        &lt;&lt;
                    </button>
                </div>

                <div class="dual-listbox-col">
                    <div class="dual-listbox-search">
                        <input type="text" id="search-assigned" class="form-control" placeholder="Search for assigned" autocomplete="off">
                    </div>
                    <select multiple size="20" id="list-assigned" class="form-control dual-listbox-select">
                        @foreach ($assigned as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-admin.box>
    </section>
@endsection

@push('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/admin/dual-listbox.js') }}"></script>
@endpush
