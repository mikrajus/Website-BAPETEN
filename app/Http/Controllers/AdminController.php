<?php

namespace App\Http\Controllers;

use App\Models\DafDocumentGroup;
use App\Models\Galeri;
use App\Models\Pengawasan;
use App\Models\Post;
use App\Models\PostKomentar;
use App\Models\Slider;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Login, logout, dan halaman dashboard.
class AdminController extends Controller
{
    // Halaman Form Login Admin (/webgo/login)
    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Proses Authentikasi Login
    public function loginProses(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (isset($user->status) && (int) $user->status !== 10) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'username' => 'Akun tidak aktif. Silakan hubungi administrator.',
                ])->onlyInput('username');
            }

            try {
                DB::table('user')->where('id', $user->id)->update(['last_login' => now()]);
            } catch (\Throwable $e) {
                // ignore
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'username' => 'Username atau password tidak sesuai dengan database admin.',
        ])->onlyInput('username');
    }

    // Halaman Dashboard CMS Admin (/webgo/dashboard)
    public function dashboard()
    {
        $totalPost = Post::count();
        $totalSlider = Slider::count();
        $totalGaleri = Galeri::count();
        $totalDokumen = DafDocumentGroup::count();
        $totalVideo = Video::count();
        $totalPengawasan = Pengawasan::count();
        $totalUser = User::count();
        $totalKomentarPending = PostKomentar::where('approved', '0')->count();

        $latestPosts = Post::with('kategori')->orderBy('id', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPost',
            'totalSlider',
            'totalGaleri',
            'totalDokumen',
            'totalVideo',
            'totalPengawasan',
            'totalUser',
            'totalKomentarPending',
            'latestPosts'
        ));
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
