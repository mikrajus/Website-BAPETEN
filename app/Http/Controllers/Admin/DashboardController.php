<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Halaman dashboard statistik CMS admin.
class DashboardController extends Controller
{
    public function index(Request $request, DashboardReportService $reportService): View
    {
        $availableYears = $reportService->getAvailableYears();
        $requestedYear = (int) $request->query('tahun', 0);
        $selectedYear = $requestedYear > 0 ? $requestedYear : ($availableYears[0] ?? (int) date('Y'));

        if (! in_array($selectedYear, $availableYears, true)) {
            array_unshift($availableYears, $selectedYear);
            rsort($availableYears);
        }

        $chartData = $reportService->getDashboardCharts($selectedYear);

        return view('admin.dashboard', compact(
            'availableYears',
            'selectedYear',
            'chartData'
        ));
    }
}
