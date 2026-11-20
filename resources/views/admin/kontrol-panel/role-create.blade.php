@extends('layouts.admin')

@section('title', 'Create Role · Admin')

@section('content')
    <section class="content-header">
        <h1>Create Role</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
            <li><a href="{{ route('admin.kontrol-panel.role') }}">Roles</a></li>
            <li class="active">Create</li>
        </ol>
    </section>

    <section class="content">
        <x-admin.box title="Create Role" size="sm" class="maxw-800">
            <form action="{{ route('admin.kontrol-panel.role.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-20">
                    <label for="rule_name" class="form-label">Rule Name</label>
                    <select id="rule_name" name="rule_name" class="form-control">
                        <option value="">(not set)</option>
                        @foreach ($ruleNames as $rName)
                            <option value="{{ $rName }}" {{ old('rule_name') === $rName ? 'selected' : '' }}>{{ $rName }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn btn-success">Create</button>
                    <a href="{{ route('admin.kontrol-panel.role') }}" class="btn ml-6">Batal</a>
                </div>
            </form>
        </x-admin.box>
    </section>
@endsection
