@extends('layouts.admin')

@section('title', 'Assignments · Admin')

@section('content')
    <section class="content-header">
        <h1>Assignments</h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Beranda</a></li>
            <li>Admin</li>
            <li class="active">Assignments</li>
        </ol>
    </section>

    <section class="content">
        <x-admin.box title="Assignments">
            <div class="summary mb-12 fs-13">
                @if ($users->total() > 0)
                    Showing <b>{{ $users->firstItem() }}-{{ $users->lastItem() }}</b> of <b>{{ $users->total() }}</b> items.
                @else
                    Showing <b>0-0</b> of <b>0</b> items.
                @endif
            </div>

            {{-- Tabel daftar user aktif untuk assignment role --}}
            <div class="table-responsive grid-view" id="w0">
                <form method="GET" action="{{ route('admin.kontrol-panel.assignment') }}" id="grid-filter-form">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th class="serial-col">#</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => request('sort') === 'username' ? '-username' : 'username']) }}" class="sort-link">Username</a>
                                </th>
                                <th class="action-column w-50">&nbsp;</th>
                            </tr>
                            <tr id="w0-filters" class="filters">
                                <td>&nbsp;</td>
                                <td>
                                    <input type="text" class="form-control" name="username" value="{{ request('username') }}" autocomplete="off">
                                </td>
                                <td>&nbsp;</td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $index => $u)
                                <tr data-key="{{ $u->id }}">
                                    <td class="text-center">{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</td>
                                    <td>{{ $u->username }}</td>
                                    <td class="action-column">
                                        <a href="{{ route('admin.kontrol-panel.assignment.show', $u->id) }}" title="View" aria-label="View">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="empty-grid">No results found.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>
            </div>

            {{-- Paginasi halaman --}}
            @if ($users->hasPages())
                <div class="mt-15">
                    <ul class="pagination m-0">
                        @if ($users->onFirstPage())
                            <li class="disabled"><span>&laquo;</span></li>
                        @else
                            <li><a href="{{ $users->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                        @endif

                        @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                            @if ($page == $users->currentPage())
                                <li class="active"><span>{{ $page }}</span></li>
                            @else
                                <li><a href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        @if ($users->hasMorePages())
                            <li><a href="{{ $users->nextPageUrl() }}" rel="next">&raquo;</a></li>
                        @else
                            <li class="disabled"><span>&raquo;</span></li>
                        @endif
                    </ul>
                </div>
            @endif
        </x-admin.box>
    </section>
@endsection
