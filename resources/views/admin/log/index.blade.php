@extends('admin.layout')

@section('title', 'Log & Statistik')

@push('styles')
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-log.css') }}" rel="stylesheet">
@endpush

@section('content')
    <x-admin.page-header title="Log & Statistik" subtitle="" />

    <section class="content">
        <div class="log-stat-box">
            <h3 class="log-stat-heading">
                <i class="fa fa-inbox"></i> Log &amp; Statistik
            </h3>

            {{-- 1. Tab Backend & Frontend --}}
            <ul class="log-tabs">
                <li class="{{ $tab === 'backend' ? 'active' : '' }}">
                    <a href="{{ route('admin.log.index', array_filter(['tab' => 'backend', 'from_date' => $fromDate, 'to_date' => $toDate])) }}">
                        Backend
                    </a>
                </li>
                <li class="{{ $tab === 'frontend' ? 'active' : '' }}">
                    <a href="{{ route('admin.log.index', array_filter(['tab' => 'frontend', 'from_date' => $fromDate, 'to_date' => $toDate])) }}">
                        Frontend
                    </a>
                </li>
            </ul>

            {{-- 5. Fitur Print & Pencarian "From Date..." dan "To..." --}}
            <div class="log-toolbar">
                <button type="button" class="btn-print-log" onclick="window.print()">
                    Print <i class="fa fa-print"></i>
                </button>

                <form method="GET" action="{{ route('admin.log.index') }}" class="log-date-form">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <input type="{{ $fromDate ? 'date' : 'text' }}"
                           name="from_date"
                           value="{{ $fromDate }}"
                           class="log-date-input"
                           placeholder="From Date..."
                           onfocus="this.type='date'"
                           onblur="if(!this.value)this.type='text'">
                    <input type="{{ $toDate ? 'date' : 'text' }}"
                           name="to_date"
                           value="{{ $toDate }}"
                           class="log-date-input"
                           placeholder="To..."
                           onfocus="this.type='date'"
                           onblur="if(!this.value)this.type='text'">
                    <button type="submit" class="btn-date-search" title="Cari berdasarkan rentang tanggal">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            {{-- 2. Grafik Statistik Pengunjung (Y = Jumlah, X = Bulan 'Tahun) --}}
            <div class="chart-wrap">
                <div class="chart-header">
                    <h4 class="chart-title">Statistik Pengunjung</h4>
                    <button type="button" class="chart-menu-btn" onclick="window.print()" title="Cetak grafik">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>

                <div class="chart-svg-container" id="visitorChartContainer">
                    <div class="chart-tooltip" id="visitorChartTooltip"></div>
                    <svg id="visitorChartSvg" width="100%" height="460" style="width: 100%; height: 460px; display: block;"></svg>
                </div>

                <div class="chart-legend">
                    <span class="chart-legend-dot"></span>
                    <span>Pengunjung</span>
                </div>
            </div>

            {{-- 4. Keterangan Menampilkan .... dari .... data di atas header tabel --}}
            <div class="log-summary">
                Menampilkan <b>{{ $logs->firstItem() ?? 0 }}-{{ $logs->lastItem() ?? 0 }}</b> dari <b>{{ number_format($logs->total(), 0, ',', '.') }}</b> data.
            </div>

            {{-- 3 & 6. Tabel Backend (6 kolom) vs Frontend (5 kolom) --}}
            <div class="table-responsive">
                <table class="table-log-stat">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th style="width: 175px;">Created At</th>
                            <th style="width: 145px;">Ip Address</th>
                            <th>Page</th>
                            <th style="width: 110px; text-align: center;">Emoticon</th>
                            @if ($tab === 'backend')
                                <th style="width: 140px;">Nama</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $l)
                            <tr>
                                <td>{{ ($logs->currentPage() - 1) * $logs->perPage() + $loop->iteration }}</td>
                                <td>{{ $l->created_at ?? '-' }}</td>
                                <td>{{ $l->ip_address ?: '-' }}</td>
                                <td>{{ $l->page ?: '/' }}</td>
                                <td class="td-emoticon">
                                    @if ($l->emoticon === null || $l->emoticon === '')
                                        &ndash;
                                    @elseif ((int) $l->emoticon === 1)
                                        😊
                                    @elseif ((int) $l->emoticon === 0)
                                        😐
                                    @else
                                        {{ $l->emoticon }}
                                    @endif
                                </td>
                                @if ($tab === 'backend')
                                    <td>{{ $l->username ?: 'superadmin' }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $tab === 'backend' ? 6 : 5 }}" style="text-align: center; padding: 28px; color: #777;">
                                    Tidak ada data pengunjung pada rentang tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="clearfix" style="margin-top: 16px;">
                    <div class="pull-right">
                        {{ $logs->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('scripts')
    <script type="application/json" id="visitor-chart-data">@json($chartPoints)</script>
    <script src="{{ \App\Support\Asset::url('assets/js/admin/log-stats.js') }}"></script>
@endsection
