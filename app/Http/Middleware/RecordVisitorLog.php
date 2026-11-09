<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RecordVisitorLog
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && $response->getStatusCode() < 400
            && ! $request->ajax()
            && ! $request->is('webgo/captcha*', 'up', 'assets/*', 'uploads/*', 'font-awesome/*', 'fonts/*', 'lang/*')
        ) {
            try {
                DB::table('log')->insert([
                    'user_id' => Auth::id(),
                    'ip_address' => Str::limit((string) $request->ip(), 32, ''),
                    'browser' => Str::limit((string) $request->userAgent(), 128, ''),
                    'page' => Str::limit('/'.ltrim($request->path(), '/'), 256, ''),
                    'created_at' => now(),
                    'emoticon' => null,
                ]);
            } catch (\Throwable $e) {
                // Abaikan jika gagal mencatat log agar tidak mengganggu request utama
            }
        }

        return $response;
    }
}
