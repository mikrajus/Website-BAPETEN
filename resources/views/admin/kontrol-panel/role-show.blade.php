@extends('layouts.admin')

@section('title', 'Role: ' . $role->name . ' · Admin')

@section('content')
    <section class="content-header">
        <h1>Role: {{ $role->name }}</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
            <li><a href="{{ route('admin.kontrol-panel.role') }}">Roles</a></li>
            <li class="active">{{ $role->name }}</li>
        </ol>
    </section>

    <section class="content">
        <x-admin.box :title="$role->name" size="sm" class="maxw-900">
            <div class="mb-20">
                <a href="{{ route('admin.kontrol-panel.role.edit', $role->name) }}" class="btn btn-primary">Update</a>
                <form action="{{ route('admin.kontrol-panel.role.destroy', $role->name) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus role {{ $role->name }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger ml-6">Delete</button>
                </form>
                <a href="{{ route('admin.kontrol-panel.role') }}" class="btn ml-6">Kembali</a>
            </div>

            <table class="table table-striped table-bordered detail-view mb-25">
                <tbody>
                    <tr>
                        <th style="width: 25%;">Name</th>
                        <td>{{ $role->name }}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>
                            @if (!empty($role->description))
                                {{ $role->description }}
                            @else
                                <span class="not-set">(not set)</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Rule Name</th>
                        <td>
                            @if (!empty($role->rule_name))
                                {{ $role->rule_name }}
                            @else
                                <span class="not-set">(not set)</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Data</th>
                        <td>
                            @if (!empty($role->data))
                                {{ $role->data }}
                            @else
                                <span class="not-set">(not set)</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Child Items / Hak Akses</th>
                        <td>
                            @forelse ($children as $child)
                                <span class="permission-chip">{{ $child }}</span>
                            @empty
                                <span class="not-set">(not set)</span>
                            @endforelse
                        </td>
                    </tr>
                </tbody>
            </table>
        </x-admin.box>
    </section>
@endsection
