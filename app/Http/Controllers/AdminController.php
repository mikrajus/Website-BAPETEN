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

    // Gambar Captcha SVG (/webgo/captcha)
    public function captcha()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, $max)];
        }

        session(['login_captcha' => $code]);

        $width = 160;
        $height = 48;
        $colors = ['#0b2545', '#1d4ed8', '#1e3a8a', '#0f766e', '#334155', '#4338ca'];

        $lines = '';
        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $stroke = $colors[array_rand($colors)];
            $lines .= sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-width="1.2" stroke-opacity="0.22" />',
                $x1,
                $y1,
                $x2,
                $y2,
                $stroke
            );
        }

        $dots = '';
        for ($i = 0; $i < 28; $i++) {
            $cx = random_int(4, $width - 4);
            $cy = random_int(4, $height - 4);
            $r = random_int(1, 2);
            $fill = $colors[array_rand($colors)];
            $dots .= sprintf(
                '<circle cx="%d" cy="%d" r="%d" fill="%s" fill-opacity="0.25" />',
                $cx,
                $cy,
                $r,
                $fill
            );
        }

        $texts = '';
        for ($i = 0; $i < strlen($code); $i++) {
            $char = $code[$i];
            $x = 20 + ($i * 26) + random_int(-2, 2);
            $y = random_int(30, 36);
            $rot = random_int(-18, 18);
            $color = $colors[array_rand($colors)];
            $texts .= sprintf(
                '<text x="%d" y="%d" fill="%s" font-family="Consolas, Monaco, monospace" font-size="24" font-weight="bold" transform="rotate(%d %d %d)">%s</text>',
                $x,
                $y,
                $color,
                $rot,
                $x,
                $y,
                $char
            );
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}">
    <defs>
        <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#f8fafc" />
            <stop offset="100%" stop-color="#e2e8f0" />
        </linearGradient>
    </defs>
    <rect width="100%" height="100%" rx="8" fill="url(#bg)" />
    {$lines}
    {$dots}
    {$texts}
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    // Proses Authentikasi Login
    public function loginProses(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'captcha.required' => 'Kode keamanan (Captcha) wajib diisi.',
        ]);

        $expectedCaptcha = session()->pull('login_captcha');
        if (! $expectedCaptcha || strtoupper(trim($credentials['captcha'])) !== strtoupper($expectedCaptcha)) {
            return back()->withErrors([
                'captcha' => 'Kode keamanan (Captcha) tidak sesuai. Silakan coba lagi.',
            ])->onlyInput('username');
        }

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
