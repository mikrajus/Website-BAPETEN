@extends('admin.layout')

@section('title', 'Administrator BAPETEN.GO.ID')

@push('styles')
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-dashboard.css') }}" rel="stylesheet">
@endpush

@section('content')
    <section class="content-header">
        <h1 class="dash-header-title">Administrator BAPETEN.GO.ID</h1>
    </section>

    <section class="content">
        <p class="dash-welcome">Selamat datang di Halaman Administrator</p>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="dash-filter-form">
            <select name="tahun" class="dash-year-select" aria-label="Pilih Tahun">
                <option value="">--Pilih Tahun--</option>
                @foreach ($availableYears as $year)
                    <option value="{{ $year }}" {{ (int) $selectedYear === (int) $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="dash-search-btn">cari</button>
        </form>

        <div class="dash-chart-box">
            <div id="chartLogReport" class="dash-chart-canvas"></div>
        </div>

        <div class="dash-chart-box">
            <div id="chartUnitKerja" class="dash-chart-canvas"></div>
        </div>
    </section>
@endsection

@section('scripts')
    @php
        $dashboardChartPayload = [
            'selectedYear' => $selectedYear,
            'categories' => $chartData['categories'],
            'units' => $chartData['units'],
        ];
    @endphp
    <script type="application/json" id="dashboard-chart-data">@json($dashboardChartPayload)</script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="{{ \App\Support\Asset::url('assets/js/admin/dashboard.js') }}"></script>
@endsection
