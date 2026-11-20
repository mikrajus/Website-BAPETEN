@extends('layouts.admin')

@section('title', 'Roles · Admin')

@section('content')
    <section class="content-header">
        <h1>Roles</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
            <li>Admin</li>
            <li class="active">Roles</li>
        </ol>
    </section>

    <section class="content">
        <x-admin.box title="Roles">
            <p class="mb-15">
                <a href="{{ route('admin.kontrol-panel.role.create') }}" class="btn btn-success">Create Role</a>
            </p>

            <div class="summary mb-12 fs-13">
                @if ($totalRoles > 0 && $roles->count() > 0)
                    Showing <b>1-{{ $roles->count() }}</b> of <b>{{ $totalRoles }}</b> {{ $totalRoles === 1 ? 'item' : 'items' }}.
                @else
                    Showing <b>0-0</b> of <b>0</b> items.
                @endif
            </div>

            {{-- Tabel GridView Role dengan baris filter pencarian inline --}}
            <div class="table-responsive grid-view" id="w0">
                <form method="GET" action="{{ route('admin.kontrol-panel.role') }}" id="grid-filter-form">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th class="serial-col">#</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => request('sort') === 'name' ? '-name' : 'name']) }}" class="sort-link">Name</a>
                                </th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => request('sort') === 'rule_name' ? '-rule_name' : 'rule_name']) }}" class="sort-link">Rule Name</a>
                                </th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => request('sort') === 'description' ? '-description' : 'description']) }}" class="sort-link">Description</a>
                                </th>
                                <th class="action-column w-75">&nbsp;</th>
                            </tr>
                            <tr id="w0-filters" class="filters">
                                <td>&nbsp;</td>
                                <td>
                                    <input type="text" class="form-control" name="name" value="{{ request('name') }}" autocomplete="off">
                                </td>
                                <td>
                                    <select class="form-control" name="rule_name">
                                        <option value=""></option>
                                        @foreach ($ruleNames as $rName)
                                            <option value="{{ $rName }}" {{ request('rule_name') === $rName ? 'selected' : '' }}>{{ $rName }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="description" value="{{ request('description') }}" autocomplete="off">
                                </td>
                                <td>&nbsp;</td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $index => $role)
                                <tr data-key="{{ $role->name }}">
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        @if (!empty($role->rule_name))
                                            {{ $role->rule_name }}
                                        @else
                                            <span class="not-set">(not set)</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (!empty($role->description))
                                            {{ $role->description }}
                                        @else
                                            <span class="not-set">(not set)</span>
                                        @endif
                                    </td>
                                    <td class="action-column">
                                        <a href="{{ route('admin.kontrol-panel.role.show', $role->name) }}" title="View" aria-label="View">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.kontrol-panel.role.edit', $role->name) }}" title="Update" aria-label="Update">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.kontrol-panel.role.destroy', $role->name) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus role {{ $role->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete" aria-label="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-grid">No results found.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>
            </div>
        </x-admin.box>
    </section>
@endsection
