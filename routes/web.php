<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route-based public storage file serving
// Works on all hostings without symlinks — routes all /storage/* through Laravel
Route::get('/storage/{path}', function (string $path) {
    // Sanitize against directory traversal attacks
    $cleanPath = str_replace(['../', '..\/', chr(0), '..%2F', '..%5C'], '', urldecode($path));
    $cleanPath = ltrim($cleanPath, '/\\');

    $fullPath = storage_path('app/public/' . $cleanPath);

    if (!file_exists($fullPath) || is_dir($fullPath)) {
        abort(404, 'File not found.');
    }

    // Detect MIME type (mime_content_type is reliable for images and PDFs)
    $mimeType = @mime_content_type($fullPath) ?: 'application/octet-stream';

    // Override for common extensions where mime_content_type may be inaccurate
    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mimeMap = [
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp',
        'pdf'  => 'application/pdf',
        'mp4'  => 'video/mp4',
        'webm' => 'video/webm',
        'mp3'  => 'audio/mpeg',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
    ];
    if (isset($mimeMap[$ext])) {
        $mimeType = $mimeMap[$ext];
    }

    return response()->file($fullPath, [
        'Content-Type'  => $mimeType,
        'Cache-Control' => 'public, max-age=2592000',  // 30 days
    ]);
})->where('path', '.*')->name('storage.serve');

// Web Installation Wizard (Locked automatically once storage/installed.lock exists)
Route::middleware([\App\Http\Middleware\PreventReinstall::class])->prefix('install')->name('install.')->group(function () {
    Route::get('/', [\App\Http\Controllers\InstallController::class, 'step1_requirements'])->name('step1');
    Route::post('/step1', [\App\Http\Controllers\InstallController::class, 'step1_post'])->name('step1.post');

    Route::get('/database', [\App\Http\Controllers\InstallController::class, 'step2_database'])->name('step2');
    Route::post('/database', [\App\Http\Controllers\InstallController::class, 'step2_post'])->name('step2.post');

    Route::get('/admin', [\App\Http\Controllers\InstallController::class, 'step3_admin'])->name('step3');
    Route::post('/admin', [\App\Http\Controllers\InstallController::class, 'step3_post'])->name('step3.post');

    Route::get('/process', [\App\Http\Controllers\InstallController::class, 'step4_process'])->name('step4');
    Route::post('/run', [\App\Http\Controllers\InstallController::class, 'step4_run'])->name('step4.run');

    Route::get('/complete', [\App\Http\Controllers\InstallController::class, 'complete'])->name('complete');
});

// Language Switcher
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['bn', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back(fallback: route('home'));
})->name('lang.switch');

// Public Pages
Route::get('/', [\App\Http\Controllers\PublicPageController::class, 'home'])->name('home');
Route::get('/about', [\App\Http\Controllers\PublicPageController::class, 'about'])->name('about');
Route::get('/leadership', [\App\Http\Controllers\PublicPageController::class, 'leadership'])->name('leadership');
Route::get('/branches', [\App\Http\Controllers\PublicPageController::class, 'branches'])->name('branches.index');
Route::get('/branches/{slug}', [\App\Http\Controllers\PublicPageController::class, 'branchDetail'])->name('branches.show');

Route::get('/news', [\App\Http\Controllers\PublicPageController::class, 'news'])->name('news.index');
Route::get('/news/{slug}', [\App\Http\Controllers\PublicPageController::class, 'newsDetail'])->name('news.show');

Route::get('/events', [\App\Http\Controllers\PublicPageController::class, 'events'])->name('events.index');
Route::get('/events/{slug}', [\App\Http\Controllers\PublicPageController::class, 'eventsDetail'])->name('events.show');

Route::get('/gallery', [\App\Http\Controllers\PublicPageController::class, 'gallery'])->name('gallery.index');
Route::get('/gallery/{slug}', [\App\Http\Controllers\PublicPageController::class, 'galleryDetail'])->name('gallery.show');

Route::get('/publications', [\App\Http\Controllers\PublicPageController::class, 'publications'])->name('publications.index');
Route::get('/publications/{slug}/download', [\App\Http\Controllers\PublicPageController::class, 'downloadPublication'])->name('publications.download');

Route::get('/membership', [\App\Http\Controllers\PublicPageController::class, 'membership'])->name('membership');
Route::post('/membership', [\App\Http\Controllers\PublicPageController::class, 'submitMembership'])->middleware(['throttle:10,1'])->name('membership.submit');

Route::get('/contact', [\App\Http\Controllers\PublicPageController::class, 'contact'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\PublicPageController::class, 'submitContact'])->middleware(['throttle:10,1'])->name('contact.submit');

Route::get('/sitemap.xml', [\App\Http\Controllers\PublicPageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [\App\Http\Controllers\PublicPageController::class, 'robots'])->name('robots');
Route::get('/dev-info', [\App\Http\Controllers\PublicPageController::class, 'devInfo'])->name('dev.info');

// Breeze dashboard redirect (used by navigation.blade.php)
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'two_factor'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');

    // News CRUD
    Route::resource('news', \App\Http\Controllers\Admin\AdminNewsController::class);

    // Events CRUD
    Route::resource('events', \App\Http\Controllers\Admin\AdminEventController::class);

    // Committee Members CRUD
    Route::resource('committee', \App\Http\Controllers\Admin\AdminCommitteeMemberController::class);

    // Branches CRUD
    Route::resource('branches', \App\Http\Controllers\Admin\AdminBranchController::class);
    Route::patch('branches/{branch}/toggle', [\App\Http\Controllers\Admin\AdminBranchController::class, 'toggle'])->name('branches.toggle');

    // Gallery CRUD
    Route::resource('gallery', \App\Http\Controllers\Admin\AdminGalleryController::class);
    Route::post('gallery/{gallery}/photos', [\App\Http\Controllers\Admin\AdminGalleryController::class, 'addPhotos'])->name('gallery.photos.store');
    Route::delete('gallery/photos/{photo}', [\App\Http\Controllers\Admin\AdminGalleryController::class, 'deletePhoto'])->name('gallery.photos.destroy');

    // Homepage Sliders CRUD
    Route::resource('sliders', \App\Http\Controllers\Admin\AdminSliderController::class);
    Route::patch('sliders/{slider}/toggle', [\App\Http\Controllers\Admin\AdminSliderController::class, 'toggle'])->name('sliders.toggle');

    // Notices & Announcements CRUD
    Route::resource('notices', \App\Http\Controllers\Admin\AdminNoticeController::class);
    Route::patch('notices/{notice}/toggle', [\App\Http\Controllers\Admin\AdminNoticeController::class, 'toggle'])->name('notices.toggle');

    // Publications CRUD
    Route::resource('publications', \App\Http\Controllers\Admin\AdminPublicationController::class);

    // Membership Applications
    Route::get('applications', [\App\Http\Controllers\Admin\AdminMembershipApplicationController::class, 'index'])->name('applications.index');
    Route::get('applications/{application}', [\App\Http\Controllers\Admin\AdminMembershipApplicationController::class, 'show'])->name('applications.show');
    Route::patch('applications/{application}/status', [\App\Http\Controllers\Admin\AdminMembershipApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::post('applications/{application}/reply', [\App\Http\Controllers\Admin\AdminMembershipApplicationController::class, 'reply'])->name('applications.reply');
    Route::delete('applications/{application}', [\App\Http\Controllers\Admin\AdminMembershipApplicationController::class, 'destroy'])->name('applications.destroy');

    // Contact Messages
    Route::get('messages', [\App\Http\Controllers\Admin\AdminContactMessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [\App\Http\Controllers\Admin\AdminContactMessageController::class, 'show'])->name('messages.show');
    Route::patch('messages/{message}/toggle-read', [\App\Http\Controllers\Admin\AdminContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
    Route::post('messages/{message}/reply', [\App\Http\Controllers\Admin\AdminContactMessageController::class, 'reply'])->name('messages.reply');
    Route::delete('messages/{message}', [\App\Http\Controllers\Admin\AdminContactMessageController::class, 'destroy'])->name('messages.destroy');

    // Super Admin Only: Site Settings, Mail Settings, Composer, Logs & Admin Users
    Route::middleware(['super_admin'])->group(function () {
        Route::get('settings', [\App\Http\Controllers\Admin\AdminSiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [\App\Http\Controllers\Admin\AdminSiteSettingController::class, 'update'])->name('settings.update');

        // Mail Configuration & Live Template Preview
        Route::get('settings/mail', [\App\Http\Controllers\Admin\AdminMailSettingController::class, 'edit'])->name('settings.mail');
        Route::put('settings/mail', [\App\Http\Controllers\Admin\AdminMailSettingController::class, 'update'])->name('settings.mail.update');
        Route::post('settings/mail/test', [\App\Http\Controllers\Admin\AdminMailSettingController::class, 'sendTestEmail'])->name('settings.mail.test');
        Route::get('settings/mail/preview', [\App\Http\Controllers\Admin\AdminMailSettingController::class, 'previewTemplate'])->name('settings.mail.preview');

        // Custom Mail Composer
        Route::get('mail/compose', [\App\Http\Controllers\Admin\AdminMailComposerController::class, 'create'])->name('mail.compose');
        Route::post('mail/send', [\App\Http\Controllers\Admin\AdminMailComposerController::class, 'send'])->middleware(['throttle:15,1'])->name('mail.send');

        // Mail Logs
        Route::get('mail/logs', [\App\Http\Controllers\Admin\AdminMailLogController::class, 'index'])->name('mail.logs');
        Route::post('mail/logs/{log}/retry', [\App\Http\Controllers\Admin\AdminMailLogController::class, 'retry'])->name('mail.logs.retry');
        Route::delete('mail/logs/{log}', [\App\Http\Controllers\Admin\AdminMailLogController::class, 'destroy'])->name('mail.logs.destroy');
        Route::post('mail/logs/clear', [\App\Http\Controllers\Admin\AdminMailLogController::class, 'clearAll'])->name('mail.logs.clear');

        // Developer Info Management
        Route::get('developer', [\App\Http\Controllers\Admin\AdminDeveloperInfoController::class, 'edit'])->name('developer.edit');
        Route::put('developer', [\App\Http\Controllers\Admin\AdminDeveloperInfoController::class, 'update'])->name('developer.update');

        // Security & Firewall Management
        Route::prefix('security')->name('security.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'index'])->name('index');
            Route::get('blocked', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'blockedIps'])->name('blocked');
            Route::post('block', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'blockIp'])->name('block');
            Route::post('unblock/{id}', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'unblockIp'])->name('unblock');
            Route::delete('blocked/{id}', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'destroyBlockedIp'])->name('blocked.destroy');
            Route::post('whitelist', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'whitelistIp'])->name('whitelist.add');
            Route::delete('whitelist/{id}', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'removeWhitelistIp'])->name('whitelist.remove');
            Route::get('logs', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'logs'])->name('logs');
            Route::post('logs/clear', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'clearLogs'])->name('logs.clear');
            Route::get('settings', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'settings'])->name('settings');
            Route::post('settings', [\App\Http\Controllers\Admin\AdminSecurityController::class, 'updateSettings'])->name('settings.update');
        });

        Route::resource('users', \App\Http\Controllers\Admin\AdminUserController::class);
    });
});

// 2FA Verification Routes
Route::middleware('web')->group(function () {
    Route::get('/2fa', [\App\Http\Controllers\Auth\TwoFactorController::class, 'show'])->name('2fa.show');
    Route::post('/2fa', [\App\Http\Controllers\Auth\TwoFactorController::class, 'verify'])->middleware(['throttle:6,1'])->name('2fa.verify');
    Route::post('/2fa/resend', [\App\Http\Controllers\Auth\TwoFactorController::class, 'resend'])->middleware(['throttle:3,1'])->name('2fa.resend');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
