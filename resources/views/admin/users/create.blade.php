@extends('admin.layout')

@section('title', 'Tambah User')

@section('content')
        <x-admin.page-header
            title="Tambah User"
            parent="Manajemen User"
            parent-route="admin.users.index"
        />

        <section class="content">

<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah User</h3>
        <div class="box-tools">
            <a href="{{ route('admin.users.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" required autofocus>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="password_confirmation">Retype Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="role">Hak Akses</label>
                        <select id="role" name="role" class="form-control" required>
                            <option value="">- Pilih Hak Akses -</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="10" {{ (string) old('status', '10') === '10' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ (string) old('status', '10') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="dokumen">Dokumen</label>
                        <input type="text" id="dokumen" name="dokumen" class="form-control" value="{{ old('dokumen') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan User
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection