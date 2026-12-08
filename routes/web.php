<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\KontrolPanelController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\MainMenuController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PengawasanController;
use App\Http\Controllers\Admin\PimpinanController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PostKategoriController;
use App\Http\Controllers\Admin\PostKomentarController;
use App\Http\Controllers\Admin\PostStatusController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PostController as PublicPostController;
use Illuminate\Support\Facades\Route;

// Route halaman publik
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('public.lang');
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/profil', [HomeController::class, 'profil'])->name('public.profil');
Route::get('/layanan-publik', [HomeController::class, 'layanan'])->name('public.layanan');
Route::get('/publikasi', [PublicPostController::class, 'index'])->name('public.publikasi');
Route::get('/berita/{slug}', [PublicPostController::class, 'show'])->name('public.berita.detail');
Route::get('/i-consep', [HomeController::class, 'iconsep'])->name('public.iconsep');
Route::get('/syarat-dan-kondisi', [HomeController::class, 'syarat'])->name('public.syarat');
Route::get('/kontak-kami', [HomeController::class, 'kontak'])->name('public.kontak');

// Route panel admin /webgo
Route::prefix('webgo')->group(function () {

    Route::get('/', function () {
        return auth()->check()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('admin.login');
    })->name('admin.index');

    // Auth
    Route::get('/login', [AuthController::class, 'loginForm'])->name('admin.login');
    Route::get('/captcha', [AuthController::class, 'captcha'])->name('admin.captcha');
    Route::post('/login', [AuthController::class, 'loginProses'])->name('admin.login.proses');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Protected routes (butuh login)
    Route::middleware(['auth'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // CRUD Berita
        Route::get('/posts', [AdminPostController::class, 'index'])->name('admin.posts.index');
        Route::get('/posts/create', [AdminPostController::class, 'create'])->name('admin.posts.create');
        Route::post('/posts', [AdminPostController::class, 'store'])->name('admin.posts.store');
        Route::post('/posts/media', [AdminPostController::class, 'uploadMedia'])->name('admin.posts.media');
        Route::get('/posts/{id}/edit', [AdminPostController::class, 'edit'])->name('admin.posts.edit');
        Route::put('/posts/{id}', [AdminPostController::class, 'update'])->name('admin.posts.update');
        Route::delete('/posts/{id}', [AdminPostController::class, 'destroy'])->name('admin.posts.destroy');
        Route::get('/posts/{id}', [AdminPostController::class, 'show'])->name('admin.posts.show');

        // CRUD Slider
        Route::get('/sliders', [SliderController::class, 'index'])->name('admin.sliders.index');
        Route::get('/sliders/create', [SliderController::class, 'create'])->name('admin.sliders.create');
        Route::post('/sliders', [SliderController::class, 'store'])->name('admin.sliders.store');
        Route::get('/sliders/{id}/edit', [SliderController::class, 'edit'])->name('admin.sliders.edit');
        Route::put('/sliders/{id}', [SliderController::class, 'update'])->name('admin.sliders.update');
        Route::patch('/sliders/{id}/toggle', [SliderController::class, 'toggle'])->name('admin.sliders.toggle');
        Route::delete('/sliders/{id}', [SliderController::class, 'destroy'])->name('admin.sliders.destroy');
        Route::get('/sliders/{id}', [SliderController::class, 'show'])
            ->whereNumber('id')->name('admin.sliders.show');

        // Galeri (albums + member files)
        Route::get('/galeri', [GaleriController::class, 'index'])->name('admin.galeri.index');
        Route::get('/galeri/create', [GaleriController::class, 'create'])->name('admin.galeri.create');
        Route::post('/galeri', [GaleriController::class, 'store'])->name('admin.galeri.store');
        Route::get('/galeri/{id}/edit', [GaleriController::class, 'edit'])->name('admin.galeri.edit');
        Route::put('/galeri/{id}', [GaleriController::class, 'update'])->name('admin.galeri.update');
        Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('admin.galeri.destroy');
        Route::post('/galeri/{id}/files', [GaleriController::class, 'storeFile'])->name('admin.galeri.files.store');
        Route::delete('/galeri/files/{id}', [GaleriController::class, 'destroyFile'])->name('admin.galeri.files.destroy');

        // Dokumen (kelompok dokumen)
        Route::get('/dokumen', [DokumenController::class, 'index'])->name('admin.dokumen.index');
        Route::get('/dokumen/create', [DokumenController::class, 'create'])->name('admin.dokumen.create');
        Route::post('/dokumen', [DokumenController::class, 'store'])->name('admin.dokumen.store');
        Route::get('/dokumen/{id}/edit', [DokumenController::class, 'edit'])->name('admin.dokumen.edit');
        Route::put('/dokumen/{id}', [DokumenController::class, 'update'])->name('admin.dokumen.update');
        Route::delete('/dokumen/{id}', [DokumenController::class, 'destroy'])->name('admin.dokumen.destroy');

        // Kategori Berita
        Route::get('/post-kategori', [PostKategoriController::class, 'index'])->name('admin.post-kategori.index');
        Route::get('/post-kategori/create', [PostKategoriController::class, 'create'])->name('admin.post-kategori.create');
        Route::post('/post-kategori', [PostKategoriController::class, 'store'])->name('admin.post-kategori.store');
        Route::get('/post-kategori/{id}', [PostKategoriController::class, 'show'])->name('admin.post-kategori.show');
        Route::get('/post-kategori/{id}/edit', [PostKategoriController::class, 'edit'])->name('admin.post-kategori.edit');
        Route::patch('/post-kategori/{id}/toggle', [PostKategoriController::class, 'toggle'])->name('admin.post-kategori.toggle');
        Route::put('/post-kategori/{id}', [PostKategoriController::class, 'update'])->name('admin.post-kategori.update');
        Route::delete('/post-kategori/{id}', [PostKategoriController::class, 'destroy'])->name('admin.post-kategori.destroy');

        // Status Berita
        Route::get('/post-status', [PostStatusController::class, 'index'])->name('admin.post-status.index');
        Route::get('/post-status/create', [PostStatusController::class, 'create'])->name('admin.post-status.create');
        Route::post('/post-status', [PostStatusController::class, 'store'])->name('admin.post-status.store');
        Route::get('/post-status/{id}', [PostStatusController::class, 'show'])->name('admin.post-status.show');
        Route::get('/post-status/{id}/edit', [PostStatusController::class, 'edit'])->name('admin.post-status.edit');
        Route::put('/post-status/{id}', [PostStatusController::class, 'update'])->name('admin.post-status.update');
        Route::delete('/post-status/{id}', [PostStatusController::class, 'destroy'])->name('admin.post-status.destroy');

        // Komentar Berita
        Route::get('/post-komentar', [PostKomentarController::class, 'index'])->name('admin.post-komentar.index');
        Route::get('/post-komentar/berita/{post}', [PostKomentarController::class, 'berita'])
            ->whereNumber('post')->name('admin.post-komentar.berita');
        Route::get('/post-komentar/{id}', [PostKomentarController::class, 'show'])
            ->whereNumber('id')->name('admin.post-komentar.show');
        Route::get('/post-komentar/{id}/edit', [PostKomentarController::class, 'edit'])
            ->whereNumber('id')->name('admin.post-komentar.edit');
        Route::put('/post-komentar/{id}', [PostKomentarController::class, 'update'])
            ->whereNumber('id')->name('admin.post-komentar.update');
        Route::get('/post-komentar/{id}/balas', [PostKomentarController::class, 'balas'])
            ->whereNumber('id')->name('admin.post-komentar.balas');
        Route::post('/post-komentar/{id}/balas', [PostKomentarController::class, 'balas'])
            ->whereNumber('id')->name('admin.post-komentar.balas-kirim');
        Route::delete('/post-komentar/{id}', [PostKomentarController::class, 'destroy'])
            ->whereNumber('id')->name('admin.post-komentar.destroy');

        // Video
        Route::get('/video', [VideoController::class, 'index'])->name('admin.video.index');
        Route::get('/video/create', [VideoController::class, 'create'])->name('admin.video.create');
        Route::post('/video', [VideoController::class, 'store'])->name('admin.video.store');
        Route::get('/video/{id}/edit', [VideoController::class, 'edit'])->name('admin.video.edit');
        Route::put('/video/{id}', [VideoController::class, 'update'])->name('admin.video.update');
        Route::patch('/video/{id}/toggle', [VideoController::class, 'toggle'])->name('admin.video.toggle');
        Route::delete('/video/{id}', [VideoController::class, 'destroy'])->name('admin.video.destroy');
        Route::get('/video/{id}', [VideoController::class, 'show'])
            ->whereNumber('id')->name('admin.video.show');

        // Menu Utama
        Route::get('/main-menu', [MainMenuController::class, 'index'])->name('admin.main-menu.index');
        Route::get('/main-menu/create', [MainMenuController::class, 'create'])->name('admin.main-menu.create');
        Route::post('/main-menu', [MainMenuController::class, 'store'])->name('admin.main-menu.store');
        Route::get('/main-menu/{id}/edit', [MainMenuController::class, 'edit'])->name('admin.main-menu.edit');
        Route::put('/main-menu/{id}', [MainMenuController::class, 'update'])->name('admin.main-menu.update');
        Route::delete('/main-menu/{id}', [MainMenuController::class, 'destroy'])->name('admin.main-menu.destroy');
        Route::get('/main-menu/{id}', [MainMenuController::class, 'show'])
            ->whereNumber('id')->name('admin.main-menu.show');

        // Menu
        Route::get('/menu', [MenuController::class, 'index'])->name('admin.menu.index');
        Route::get('/menu/create', [MenuController::class, 'create'])->name('admin.menu.create');
        Route::post('/menu', [MenuController::class, 'store'])->name('admin.menu.store');
        Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('admin.menu.edit');
        Route::put('/menu/{id}', [MenuController::class, 'update'])->name('admin.menu.update');
        Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('admin.menu.destroy');
        Route::get('/menu/{id}', [MenuController::class, 'show'])
            ->whereNumber('id')->name('admin.menu.show');

        // Pengawasan
        Route::get('/pengawasan', [PengawasanController::class, 'index'])->name('admin.pengawasan.index');
        Route::get('/pengawasan/create', [PengawasanController::class, 'create'])->name('admin.pengawasan.create');
        Route::post('/pengawasan', [PengawasanController::class, 'store'])->name('admin.pengawasan.store');
        Route::get('/pengawasan/{id}/edit', [PengawasanController::class, 'edit'])->name('admin.pengawasan.edit');
        Route::put('/pengawasan/{id}', [PengawasanController::class, 'update'])->name('admin.pengawasan.update');
        Route::delete('/pengawasan/{id}', [PengawasanController::class, 'destroy'])->name('admin.pengawasan.destroy');

        // Pimpinan
        Route::get('/pimpinan', [PimpinanController::class, 'index'])->name('admin.pimpinan.index');
        Route::get('/pimpinan/create', [PimpinanController::class, 'create'])->name('admin.pimpinan.create');
        Route::post('/pimpinan', [PimpinanController::class, 'store'])->name('admin.pimpinan.store');
        Route::get('/pimpinan/{id}/edit', [PimpinanController::class, 'edit'])->name('admin.pimpinan.edit');
        Route::put('/pimpinan/{id}', [PimpinanController::class, 'update'])->name('admin.pimpinan.update');
        Route::delete('/pimpinan/{id}', [PimpinanController::class, 'destroy'])->name('admin.pimpinan.destroy');

        // User
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        // Log Pengunjung / Statistik
        Route::get('/log', [LogController::class, 'index'])->name('admin.log.index');

        // Kontrol Panel (masih kerangka, data dari database menyusul)
        Route::get('/kontrol-panel/generator', [KontrolPanelController::class, 'generator'])
            ->name('admin.kontrol-panel.generator');
        Route::get('/kontrol-panel/route', [KontrolPanelController::class, 'route'])
            ->name('admin.kontrol-panel.route');
        Route::post('/kontrol-panel/route/create', [KontrolPanelController::class, 'createRoute'])
            ->name('admin.kontrol-panel.route.create');
        Route::post('/kontrol-panel/route/assign', [KontrolPanelController::class, 'assignRoutes'])
            ->name('admin.kontrol-panel.route.assign');
        Route::post('/kontrol-panel/route/remove', [KontrolPanelController::class, 'removeRoutes'])
            ->name('admin.kontrol-panel.route.remove');
        Route::get('/kontrol-panel/route/refresh', [KontrolPanelController::class, 'refreshRoutes'])
            ->name('admin.kontrol-panel.route.refresh');
        Route::get('/kontrol-panel/role', [KontrolPanelController::class, 'role'])
            ->name('admin.kontrol-panel.role');
        Route::get('/kontrol-panel/role/create', [KontrolPanelController::class, 'createRole'])
            ->name('admin.kontrol-panel.role.create');
        Route::post('/kontrol-panel/role', [KontrolPanelController::class, 'storeRole'])
            ->name('admin.kontrol-panel.role.store');
        Route::get('/kontrol-panel/role/{name}', [KontrolPanelController::class, 'showRole'])
            ->name('admin.kontrol-panel.role.show');
        Route::get('/kontrol-panel/role/{name}/edit', [KontrolPanelController::class, 'editRole'])
            ->name('admin.kontrol-panel.role.edit');
        Route::put('/kontrol-panel/role/{name}', [KontrolPanelController::class, 'updateRole'])
            ->name('admin.kontrol-panel.role.update');
        Route::delete('/kontrol-panel/role/{name}', [KontrolPanelController::class, 'destroyRole'])
            ->name('admin.kontrol-panel.role.destroy');
        Route::get('/kontrol-panel/assignment', [KontrolPanelController::class, 'assignment'])
            ->name('admin.kontrol-panel.assignment');
        Route::get('/kontrol-panel/assignment/{id}', [KontrolPanelController::class, 'showAssignment'])
            ->name('admin.kontrol-panel.assignment.show');
        Route::post('/kontrol-panel/assignment/{id}/assign', [KontrolPanelController::class, 'assignUserRole'])
            ->name('admin.kontrol-panel.assignment.assign');
        Route::post('/kontrol-panel/assignment/{id}/revoke', [KontrolPanelController::class, 'revokeUserRole'])
            ->name('admin.kontrol-panel.assignment.revoke');
    });
});

// Route lain
Route::middleware(['web', 'auth'])->prefix('webgo')->name('admin.')->group(function () {
    //route khusus superadmin untuk mulai virtual login
    Route::middleware(['superadmin'])->group(function () {
        Route::post('/users/{id}/impersonate', [ImpersonationController::class, 'start'])
            ->name('users.impersonate');
    });

    //Route untuk kembaliu ke akun asli
    Route::post('/impersonate/leave', [ImpersonationController::class, 'leave'])
        ->name('impersonate.leave');
});