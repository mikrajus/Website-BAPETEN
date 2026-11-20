@extends('layouts.admin')

@section('title', 'Update Role: ' . $role->name . ' · Admin')

@section('content')
    <section class="content-header">
        <h1>Update Role: {{ $role->name }}</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
            <li><a href="{{ route('admin.kontrol-panel.role') }}">Roles</a></li>
            <li><a href="{{ route('admin.kontrol-panel.role.show', $role->name) }}">{{ $role->name }}</a></li>
            <li class="active">Update</li>
        </ol>
    </section>

    <section class="content">
        <x-admin.box :title="'Update Role: ' . $role->name" size="sm" class="maxw-800">
            <form action="{{ route('admin.kontrol-panel.role.update', $role->name) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $role->description) }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-20">
                    <label for="rule_name" class="form-label">Rule Name</label>
                    <select id="rule_name" name="rule_name" class="form-control">
                        <option value="">(not set)</option>
                        @foreach ($ruleNames as $rName)
                            <option value="{{ $rName }}" {{ old('rule_name', $role->rule_name) === $rName ? 'selected' : '' }}>{{ $rName }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.kontrol-panel.role') }}" class="btn ml-6">Batal</a>
                </div>
            </form>
        </x-admin.box>
    </section>
@endsection
