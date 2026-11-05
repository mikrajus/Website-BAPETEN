<?php

namespace App\Http\Controllers\Admin;  

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ImpersonationController extends Controller
{
    // Mulai virtual login sebagain user lain (hanya superadmin)
    public function start(Request $request, $id)
    {
        $actor = Auth::user();

        //hanya superadmin
        if (!$actor || !$actor->isSuperadmin()){
            abort(403);
        }

        // cegah nested impersonation
        if (session()->has('impersonator_id')){
            abort(409, 'Tidak dapat melakukan login sebagai user login sebagai lagi saat sedang dalam sesi virtual login.');
        }

        //Tidak boleh login sebagai diri sendiri
        if ((int)$actor->id === (int)$id) {
            return back()->with('error', 'Tidak dapat login sebagai akun sendiri.');
        }

        $target = User::findOrFail($id);

        //Hanya boleh untuk user aktif
        if((int)$target->status !== 10){
            return back()->with('error', 'Hanya dapat login sebagaii user yang aktif.');
        }

        //Validasi password superadmin pelaku
        $request->validate([
            'current_password' => ['required', 'string'],
        ], [
            'current_password.required' => 'Masukkan password akun Anda untuk konfirmasi.',
        ]);

        if (!Hash::check($request->current_password, $actor->getAuthPassword())){
            return back()->with('error', 'Password konfirmasi salah.');
        }

        // Catat audit log sebelum switch
        $logID = DB::table('auth_impersonation_log')->insertGetId([
            'actor_id' => $actor->id,
            'target_id' => $target->id,
            'started_at' => now(),
            'ended_at' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'reason' => 'manual',
        ]);

        //simpan data impersonasi di session
        session([
            'impersonator_id' => $actor->id,
            'impersonator_name' => $actor->username,
            'impersonation_started_at' => now(),
            'impersonation_expires_at' => now()->addMinutes(30),
            'impersonation_log_id' => $logID,
        ]);

        //login sebagai target
        Auth::login($target);
        session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Anda sekarang login sebagai:' . $target->username);
    }

//kembali ke akun asli
public function leave(Request $request)
{
    if (!session()->has('impersonator_id')) {
        abort(403, 'Tidak ada sesi impersonasi yang aktif.');
    }

    $impersonatorId = session('impersonator_id');
    $targetId = Auth::id();
    $logId = session('impersonation_log_id');

    //akhiri audit log
    if ($logId){
        DB::table('auth_impersonation_log')
            ->where('id', $logId)
            ->whereNull('ended_at')
            ->update(['ended_at' => now()]);
    } 
    elseif ($impersonatorId && $targetId){
        DB::table('auth_impersonation_log')
            ->where('actor_id', $impersonatorId)
            ->where('target_id' , $targetId)
            ->whereNull('ended_at')
            ->orderBy('id', 'desc')
            ->limit(1)
            ->update(['ended_at' => now()]);
    }
            
    //kembalikan ke akun asli
    Auth::loginUsingId($impersonatorId);

    //Hapus seluruh data impersonasi
    session()->forget([
        'impersonator_id',
        'impersonator_name',
        'impersonation_started_at',
        'impersonation_expires_at',
        'impersonation_log_id'
    ]);

    session()->regenerate();

    return redirect()->route('admin.users.index')
        ->with('success', 'Berhasil kembali ke akun asli.');    
}

}