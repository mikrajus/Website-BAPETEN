@extends('layouts.admin')

@section('title', 'Assignment: ' . $user->username . ' · Admin')

@section('content')
    <section class="content-header">
        <h1>Assignment: {{ $user->username }}</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
            <li><a href="{{ route('admin.kontrol-panel.assignment') }}">Assignments</a></li>
            <li class="active">{{ $user->username }}</li>
        </ol>
    </section>

    <section class="content">
        <x-admin.box
            data-dual-listbox
            data-assign-url="{{ route('admin.kontrol-panel.assignment.assign', $user->id) }}"
            data-remove-url="{{ route('admin.kontrol-panel.assignment.revoke', $user->id) }}"
            data-payload-key="items">

            <div class="d-flex justify-between items-center mb-20">
                <h1 class="box-page-title-sm m-0">{{ $user->username }}</h1>
                <a href="{{ route('admin.kontrol-panel.assignment') }}" class="btn">
                    <i class="fa fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>

            {{-- Dual listbox: Available Roles (kiri) & Assigned Roles (kanan) --}}
            <div class="dual-listbox">
                <div class="dual-listbox-col">
                    <div class="dual-listbox-search">
                        <input type="text" id="search-available" class="form-control" placeholder="Search for available" autocomplete="off">
                    </div>
                    <select multiple size="15" id="list-available" class="form-control dual-listbox-select select-roles">
                        @foreach ($available as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="dual-listbox-actions">
                    <button type="button" id="btn-assign" class="btn btn-success btn-transfer" title="Assign Role">
                        &gt;&gt;
                    </button>
                    <button type="button" id="btn-revoke" class="btn btn-danger btn-transfer" title="Revoke Role">
                        &lt;&lt;
                    </button>
                </div>

                <div class="dual-listbox-col">
                    <div class="dual-listbox-search">
                        <input type="text" id="search-assigned" class="form-control" placeholder="Search for assigned" autocomplete="off">
                    </div>
                    <select multiple size="15" id="list-assigned" class="form-control dual-listbox-select select-roles">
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
