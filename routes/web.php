<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Member\MemberCardController;
use App\Http\Controllers\Member\MemberDashboardController;
use App\Http\Controllers\Member\MemberResourceController;
use App\Http\Controllers\Panel\Admin\ActivityLogController;
use App\Http\Controllers\Panel\Admin\ManageUsersController;
use App\Http\Controllers\Panel\Admin\SettingController;
use App\Http\Controllers\Panel\PanelDashboardController;
use App\Http\Controllers\Panel\PanelEventController;
use App\Http\Controllers\Panel\PanelGalleryController;
use App\Http\Controllers\Panel\PanelPostController;
use App\Http\Controllers\Panel\ResourceModerationController;
use App\Http\Controllers\Panel\UserVerificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Area Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil-mgmp', [PublicController::class, 'profile'])->name('profil-mgmp');
Route::get('/berita', [PublicController::class, 'news'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'showNews'])->name('berita.show');
Route::get('/pengumuman', [PublicController::class, 'announcements'])->name('pengumuman.index');
Route::get('/bank-modul', [PublicController::class, 'resources'])->name('bank-modul.index');
Route::get('/agenda', [EventController::class, 'index'])->name('agenda.index');
Route::get('/agenda/{slug}', [EventController::class, 'show'])->name('agenda.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');
Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/{slug}', [ForumController::class, 'show'])->where('slug', '^(?!buat$).*')->name('forum.show');
Route::get('/verifikasi-kartu/{code}', [MemberCardController::class, 'verify'])->name('verifikasi-kartu');

Route::get('/manifest.webmanifest', function () {
    $logo = null;
    try {
        $logo = \App\Models\Setting::where('key', 'site_logo')->value('value');
    } catch (\Throwable) {
        $logo = null;
    }

    if ($logo) {
        $ext = strtolower(pathinfo($logo, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };
        $iconUrl = asset('storage/' . $logo);
        $icons = [
            ['src' => $iconUrl, 'sizes' => '192x192', 'type' => $mime, 'purpose' => 'any'],
            ['src' => $iconUrl, 'sizes' => '512x512', 'type' => $mime, 'purpose' => 'any'],
            ['src' => $iconUrl, 'sizes' => '512x512', 'type' => $mime, 'purpose' => 'maskable'],
        ];
    } else {
        $icons = [
            ['src' => asset('favicon.svg'), 'sizes' => 'any', 'type' => 'image/svg+xml', 'purpose' => 'any maskable'],
        ];
    }

    return response()->json([
        'name' => 'MGMP Informatika & KKA SMK Kab. Mojokerto',
        'short_name' => 'MGMP TI-KKA',
        'description' => 'Portal resmi Guru Informatika & KKA SMK Kabupaten Mojokerto.',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'background_color' => '#071636',
        'theme_color' => '#071636',
        'orientation' => 'portrait-primary',
        'icons' => $icons,
    ])->header('Content-Type', 'application/manifest+json; charset=UTF-8');
})->name('manifest');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area Anggota (super_admin, pengurus, anggota)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin,pengurus,pembina,anggota'])->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::get('/kartu-anggota', [MemberCardController::class, 'show'])->name('kartu-anggota.index');

    Route::get('/forum/buat', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::post('/forum/{topic}/balas', [ForumController::class, 'reply'])->name('forum.reply');
    Route::patch('/forum/{topic}/terjawab', [ForumController::class, 'toggleSolved'])->name('forum.solved');
    Route::patch('/forum/{topic}/pin', [ForumController::class, 'togglePin'])->name('forum.pin');
    Route::patch('/forum/{topic}/jawaban-terbaik/{reply}', [ForumController::class, 'markBestAnswer'])->name('forum.best-answer');
    Route::delete('/forum/{topic}', [ForumController::class, 'destroy'])->name('forum.destroy');
    Route::delete('/forum/{topic}/balas/{reply}', [ForumController::class, 'destroyReply'])->name('forum.reply.destroy');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    Route::post('/agenda/{event}/presensi', [EventController::class, 'attend'])->name('agenda.attend');
    Route::get('/sertifikat-saya', [EventController::class, 'myCertificates'])->name('sertifikat.index');
    Route::get('/sertifikat/{attendance}/cetak', [EventController::class, 'printCertificate'])->name('sertifikat.cetak');

    Route::prefix('modul-saya')->name('modul-saya.')->group(function () {
        Route::get('/', [MemberResourceController::class, 'index'])->name('index');
        Route::get('/create', [MemberResourceController::class, 'create'])->name('create');
        Route::post('/', [MemberResourceController::class, 'store'])->name('store');
        Route::get('/{resource}/edit', [MemberResourceController::class, 'edit'])->name('edit');
        Route::put('/{resource}', [MemberResourceController::class, 'update'])->name('update');
        Route::delete('/{resource}', [MemberResourceController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Area Pengurus Inti (super_admin, pengurus)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin,pengurus,pembina'])
    ->prefix('panel')
    ->name('panel.')
    ->group(function () {
        Route::get('/', [PanelDashboardController::class, 'index'])->name('index');

        // Verifikasi user
        Route::get('/verifikasi-user', [UserVerificationController::class, 'index'])->name('verifikasi-user.index');
        Route::patch('/verifikasi-user/{user}', [UserVerificationController::class, 'update'])->name('verifikasi-user.update');

        // CRUD berita
        Route::prefix('berita')->name('berita.')->group(function () {
            Route::get('/', [PanelPostController::class, 'index'])->name('index');
            Route::get('/create', [PanelPostController::class, 'create'])->name('create');
            Route::post('/', [PanelPostController::class, 'store'])->name('store');
            Route::get('/{post}/edit', [PanelPostController::class, 'edit'])->name('edit');
            Route::put('/{post}', [PanelPostController::class, 'update'])->name('update');
            Route::delete('/{post}', [PanelPostController::class, 'destroy'])->name('destroy');
        });

        // CRUD pengumuman
        Route::prefix('pengumuman')->name('pengumuman.')->group(function () {
            Route::get('/', [PanelPostController::class, 'index'])->name('index');
            Route::get('/create', [PanelPostController::class, 'create'])->name('create');
            Route::post('/', [PanelPostController::class, 'store'])->name('store');
            Route::get('/{post}/edit', [PanelPostController::class, 'edit'])->name('edit');
            Route::put('/{post}', [PanelPostController::class, 'update'])->name('update');
            Route::delete('/{post}', [PanelPostController::class, 'destroy'])->name('destroy');
        });

        // Moderasi & upload modul
        Route::get('/moderasi-modul', [ResourceModerationController::class, 'index'])->name('moderasi-modul.index');
        Route::get('/moderasi-modul/create', [ResourceModerationController::class, 'create'])->name('moderasi-modul.create');
        Route::post('/moderasi-modul', [ResourceModerationController::class, 'store'])->name('moderasi-modul.store');
        Route::get('/moderasi-modul/{resource}/edit', [ResourceModerationController::class, 'edit'])->name('moderasi-modul.edit');
        Route::put('/moderasi-modul/{resource}', [ResourceModerationController::class, 'updateDetails'])->name('moderasi-modul.update-details');
        Route::patch('/moderasi-modul/{resource}', [ResourceModerationController::class, 'update'])->name('moderasi-modul.update');
        Route::delete('/moderasi-modul/{resource}', [ResourceModerationController::class, 'destroy'])->name('moderasi-modul.destroy');

        // Agenda & daftar hadir
        Route::prefix('agenda')->name('agenda.')->group(function () {
            Route::get('/', [PanelEventController::class, 'index'])->name('index');
            Route::get('/create', [PanelEventController::class, 'create'])->name('create');
            Route::post('/', [PanelEventController::class, 'store'])->name('store');
            Route::get('/{event}/edit', [PanelEventController::class, 'edit'])->name('edit');
            Route::put('/{event}', [PanelEventController::class, 'update'])->name('update');
            Route::patch('/{event}/toggle-presensi', [PanelEventController::class, 'toggleAttendance'])->name('toggle-presensi');
            Route::get('/{event}/peserta', [PanelEventController::class, 'attendees'])->name('peserta');
            Route::get('/{event}/peserta/export', [PanelEventController::class, 'exportAttendees'])->name('peserta.export');
            Route::delete('/{event}', [PanelEventController::class, 'destroy'])->name('destroy');
        });

        // Galeri kegiatan
        Route::prefix('galeri')->name('galeri.')->group(function () {
            Route::get('/', [PanelGalleryController::class, 'index'])->name('index');
            Route::get('/create', [PanelGalleryController::class, 'create'])->name('create');
            Route::post('/', [PanelGalleryController::class, 'store'])->name('store');
            Route::get('/{gallery}/edit', [PanelGalleryController::class, 'edit'])->name('edit');
            Route::put('/{gallery}', [PanelGalleryController::class, 'update'])->name('update');
            Route::delete('/{gallery}', [PanelGalleryController::class, 'destroy'])->name('destroy');
        });

        /*
        |--------------------------------------------------------------------------
        | Area Khusus Super Admin (super_admin)
        |--------------------------------------------------------------------------
        */
        Route::middleware('role:super_admin')
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::get('/kelola-pengurus', [ManageUsersController::class, 'index'])->name('kelola-pengurus');
                Route::get('/kelola-pengurus/export', [ManageUsersController::class, 'export'])->name('kelola-pengurus.export');
                Route::patch('/kelola-pengurus/{user}/role', [ManageUsersController::class, 'updateRole'])->name('kelola-pengurus.role');
                Route::delete('/kelola-pengurus/{user}', [ManageUsersController::class, 'destroy'])->name('kelola-pengurus.destroy');

                Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan');
                Route::put('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');

                Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('log-aktivitas');
            });
    });
