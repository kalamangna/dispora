<?php

use App\Http\Controllers\AchievementsController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\InformationRequestController as AdminInformationRequestController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PpidDocumentController as AdminPpidDocumentController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AthletesDirectoryController;
use App\Http\Controllers\CoachingController;
use App\Http\Controllers\FacilitiesController;
use App\Http\Controllers\InformationRequestController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\PpidController;
use App\Http\Controllers\SportsDirectoryController;
use App\Http\Controllers\YouthOrganizationsController;
use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/cabang-olahraga', [SportsDirectoryController::class, 'index'])->name('sports.index');
Route::get('/direktori-atlet', [AthletesDirectoryController::class, 'index'])->name('athletes.index');
Route::get('/prestasi-olahraga', [AchievementsController::class, 'index'])->name('achievements.index');
Route::get('/organisasi-kepemudaan', [YouthOrganizationsController::class, 'index'])->name('youth.index');
Route::get('/pembinaan-olahraga', [CoachingController::class, 'index'])->name('coaching.index');
Route::get('/sarana-prasarana', [FacilitiesController::class, 'index'])->name('facilities.index');
Route::get('/berita', [PostsController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PostsController::class, 'show'])->name('posts.show');
Route::get('/profil', [PagesController::class, 'profile'])->name('pages.profile');
Route::get('/ppid', [PpidController::class, 'index'])->name('ppid.index');
Route::get('/ppid/permohonan', [InformationRequestController::class, 'create'])->name('ppid.requests.create');
Route::post('/ppid/permohonan', [InformationRequestController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('ppid.requests.store');
Route::get('/ppid/permohonan/berhasil', [InformationRequestController::class, 'submitted'])->name('ppid.requests.submitted');
Route::get('/ppid/lacak', [InformationRequestController::class, 'showTrack'])->name('ppid.requests.track');
Route::post('/ppid/lacak', [InformationRequestController::class, 'track'])
    ->middleware('throttle:15,1')
    ->name('ppid.requests.track.submit');
Route::get('/ppid/lacak/berkas/{informationRequest:id}', [InformationRequestController::class, 'downloadResponse'])
    ->middleware(['signed', 'throttle:20,1'])
    ->name('ppid.requests.download');
Route::get('/ppid/keberatan', [InformationRequestController::class, 'createObjection'])->name('ppid.objections.create');
Route::post('/ppid/keberatan', [InformationRequestController::class, 'storeObjection'])
    ->middleware('throttle:5,10')
    ->name('ppid.objections.store');
Route::get('/ppid/keberatan/berhasil', [InformationRequestController::class, 'objectionSubmitted'])->name('ppid.objections.submitted');
Route::permanentRedirect('/dokumen', '/ppid')->name('pages.documents');

Route::get('/sitemap.xml', function (): Response {
    $staticUrls = [
        route('home'),
        route('sports.index'),
        route('athletes.index'),
        route('achievements.index'),
        route('youth.index'),
        route('coaching.index'),
        route('facilities.index'),
        route('posts.index'),
        route('pages.profile'),
        route('ppid.index'),
        route('ppid.requests.create'),
        route('ppid.requests.track'),
        route('ppid.objections.create'),
    ];

    $posts = Post::query()
        ->orderByDesc('published_at')
        ->get(['slug', 'published_at', 'updated_at_source']);

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
        .view('sitemap', ['staticUrls' => $staticUrls, 'posts' => $posts])->render();

    return response($xml, 200)
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::middleware(['guest', 'admin_headers'])->prefix('admin')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    // Batas IP longgar untuk menahan flood username acak; batas per username+IP ada di AuthController.
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('admin.login.store');
});

Route::middleware(['auth', 'admin_headers'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::redirect('/', '/admin/berita')->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('/berita', [AdminPostController::class, 'index'])->name('posts.index');
    Route::get('/berita/tambah', [AdminPostController::class, 'create'])->name('posts.create');
    Route::post('/berita', [AdminPostController::class, 'store'])->name('posts.store');
    Route::post('/berita/gambar', [AdminPostController::class, 'uploadImage'])
        ->middleware('throttle:30,1')
        ->name('posts.images.store');
    Route::get('/berita/{post:id}/edit', [AdminPostController::class, 'edit'])->name('posts.edit');
    Route::put('/berita/{post:id}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('/berita/{post:id}', [AdminPostController::class, 'destroy'])->name('posts.destroy');

    Route::redirect('/halaman', '/admin/profil', 301);
    Route::get('/profil', [AdminPageController::class, 'index'])->name('profiles.index');
    Route::get('/profil/tambah', [AdminPageController::class, 'create'])->name('profiles.create');
    Route::post('/profil', [AdminPageController::class, 'store'])->name('profiles.store');
    Route::get('/profil/{page:id}/edit', [AdminPageController::class, 'edit'])->name('profiles.edit');
    Route::put('/profil/{page:id}', [AdminPageController::class, 'update'])->name('profiles.update');
    Route::delete('/profil/{page:id}', [AdminPageController::class, 'destroy'])->name('profiles.destroy');

    Route::get('/ppid', [AdminPpidDocumentController::class, 'index'])->name('ppid.index');
    Route::get('/ppid/tambah', [AdminPpidDocumentController::class, 'create'])->name('ppid.create');
    Route::post('/ppid', [AdminPpidDocumentController::class, 'store'])->name('ppid.store');

    Route::get('/ppid/permohonan', [AdminInformationRequestController::class, 'index'])->name('ppid.requests.index');
    Route::get('/ppid/permohonan/{informationRequest:id}', [AdminInformationRequestController::class, 'show'])->name('ppid.requests.show');
    Route::put('/ppid/permohonan/{informationRequest:id}', [AdminInformationRequestController::class, 'update'])->name('ppid.requests.update');
    Route::put('/ppid/permohonan/{informationRequest:id}/keberatan', [AdminInformationRequestController::class, 'updateObjection'])->name('ppid.requests.objection.update');
    Route::get('/ppid/permohonan/{informationRequest:id}/berkas', [AdminInformationRequestController::class, 'file'])->name('ppid.requests.file');
    Route::delete('/ppid/permohonan/{informationRequest:id}', [AdminInformationRequestController::class, 'destroy'])->name('ppid.requests.destroy');

    Route::get('/ppid/{ppidDocument:id}/edit', [AdminPpidDocumentController::class, 'edit'])->name('ppid.edit');
    Route::put('/ppid/{ppidDocument:id}', [AdminPpidDocumentController::class, 'update'])->name('ppid.update');
    Route::delete('/ppid/{ppidDocument:id}', [AdminPpidDocumentController::class, 'destroy'])->name('ppid.destroy');

    Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::middleware('super_admin')->group(function (): void {
        Route::get('/akun', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/akun/tambah', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/akun', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/akun/{user:id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/akun/{user:id}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/akun/{user:id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/audit-log', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
