<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

// Rekap kunjungan, digabung dengan nama user yang login.
class LogController extends Controller
{
    public function index()
    {
        $logs = DB::table('log')
            ->leftJoin('user', 'user.id', '=', 'log.user_id')
            ->select('log.*', 'user.username')
            ->orderBy('log.id', 'desc')
            ->paginate(50);

        return view('admin.log.index', compact('logs'));
    }
}
