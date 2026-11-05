<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ImpersonationTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('impersonator_id')) {
            $expires = session('impersonation_expires_at');
            if ($expires && now()->gt($expires)) {
                $impersonatorId = session('impersonator_id');
                $targetId = Auth::id();

                if ($targetId) {
                    try {
                        DB::table('auth_impersonation_log')
                            ->where('actor_id', $impersonatorId)
                            ->where('target_id', $targetId)
                            ->whereNull('ended_at')
                            ->orderBy('id', 'desc')
                            ->limit(1)
                            ->update(['ended_at' => now()]);
                    } catch (\Throwable $e) {
                    }
                }

                try {
                    Auth::loginUsingId($impersonatorId);
                } catch (\Throwable $e) {
                }
                session()->forget(['impersonator_id', 'impersonator_name', 'impersonation_started_at', 'impersonation_expires_at', 'impersonation_log_id']);
                session()->regenerate();

                return redirect()->route('admin.users.index')->with('warning', 'Sesi "Login sebagai" telah berakhir otomatis (timeout).');
            }
        }

        return $next($request);
    }
}
