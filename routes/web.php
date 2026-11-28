<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Services\DoorDashService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use App\Services\UberDirectService;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CustomerAccountController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


// Terminal-Free Safe Setup & Repair Route
Route::get('/system-setup-run', function (Request $request) {
    try {
        // 1. Check if users table exists and contains an "admin" username
        $isDatabaseInitialized = Schema::hasTable('users') && DB::table('users')->where('username', 'shahibur')->exists();

        // 2. If database IS initialized, strictly enforce admin authentication
        if ($isDatabaseInitialized) {
            if (! Auth::check() || ! in_array(Auth::user()->role ?? null, ['admin', 'staff'])) {
                abort(403, 'Unauthorized access. System is already initialized; only logged-in administrators can run system repair.');
            }
        }

        // 2.5 Forcefully delete obsolete ManageDishOptions Filament files if they exist (server-agnostic)
        $obsoleteFiles = [
            base_path('app/Filament/Pages/ManageDishOptions.php'),
            base_path('resources/views/filament/pages/manage-dish-options.blade.php'),
        ];

        foreach ($obsoleteFiles as $obsoleteFile) {
            if (file_exists($obsoleteFile)) {
                // Try multiple deletion strategies so it works regardless of filesystem wrapper
                $deleted = false;

                if (function_exists('unlink')) {
                    $deleted = @unlink($obsoleteFile);
                }

                if (! $deleted && class_exists('Illuminate\Support\Facades\File')) {
                    try {
                        $deleted = \Illuminate\Support\Facades\File::delete($obsoleteFile);
                    } catch (\Throwable $t) {
                        $deleted = false;
                    }
                }

                if (! $deleted) {
                    // Last resort: attempt to make writable then unlink again
                    @chmod($obsoleteFile, 0775);
                    @unlink($obsoleteFile);
                }

                // If the file still exists after all attempts, fail loudly with a clear path
                if (file_exists($obsoleteFile)) {
                    throw new \RuntimeException('Unable to delete obsolete file: ' . $obsoleteFile . ' (check file permissions / open_basedir restrictions).');
                }
            }
        }

        // 3. Ensure required framework directories exist
        $dirs = [
            storage_path('framework/views'),
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            base_path('bootstrap/cache'),
        ];

        foreach ($dirs as $dir) {
            if (! File::exists($dir)) {
                File::makeDirectory($dir, 0775, true, true);
            }
        }

        // Repair public storage directory link safely
        $publicStorage = public_path('storage');
        if (File::exists($publicStorage) && !is_link($publicStorage) && is_dir($publicStorage)) {
            File::deleteDirectory($publicStorage);
        }

        $dbImported = false;

        // 4. Run initial database import if "admin" username DOES NOT exist in users table
        if (! $isDatabaseInitialized) {
            $sqlPath = base_path('database/database.sql');

            if (! File::exists($sqlPath)) {
                return '<h1>Error:</h1><p>Database is uninitialized, but SQL database file was not found at <code>database/database.sql</code>.</p>';
            }

            // Get PDO instance and disable foreign key checks
            $pdo = DB::connection()->getPdo();
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0;');

            // Drop existing partial tables if any exist
            $databaseName = DB::connection()->getDatabaseName();
            $tables = DB::select('SHOW TABLES');
            $columnName = "Tables_in_{$databaseName}";

            foreach ($tables as $table) {
                if (isset($table->$columnName)) {
                    $tableName = $table->$columnName;
                    $pdo->exec("DROP TABLE IF EXISTS `{$tableName}`");
                }
            }

            // Import raw SQL dump
            $sql = File::get($sqlPath);
            $pdo->exec($sql);

            // Re-enable foreign key checks
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1;');
            $dbImported = true;
        }

            // 5. Run ONLY the specific fulfillment timing migration file
            // Artisan::call('migrate', [
            //     '--path' => 'database/migrations/2026_10_29_101409_add_fulfillment_timing_to_orders_table.php',
            //     '--force' => true,
            // ]);

            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_11_19_055553_add_side_and_addon_rules_to_menu_items_table.php',
                '--force' => true,
            ]);

            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_11_19_071059_add_allowed_soup_salad_options_to_menu_items_table.php',
                '--force' => true,
            ]);

        // 5. Clear application caches and rebuild storage link
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('storage:link');
        Artisan::call('optimize:clear');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $dbImported
                    ? 'Initial database tables were created from dump and caches were cleared.'
                    : 'Application cache, config, routes, views, migrations, and storage symlinks were safely refreshed.',
            ]);
        }

        if ($dbImported) {
            return '<h1>System Setup Complete!</h1><p>Initial database tables were created from dump and caches were cleared.</p>';
        }

        return '<h1>System Repaired &amp; Cache Cleared!</h1><p>Application cache, config, routes, views, migrations, and storage symlinks were safely refreshed.</p>';

    } catch (\Exception $e) {
        try {
            DB::connection()->getPdo()->exec('SET FOREIGN_KEY_CHECKS = 1;');
        } catch (\Exception $ex) {
            // Silence fallback exception
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }

        return response('<h1>Setup Error:</h1><pre>' . e($e->getMessage()) . '</pre>', 500);
    }
});

Route::get('/coming-soon', function () {
    $settings = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::all()->pluck('value', 'key')->toArray()
        : [];

    return view('coming-soon', compact('settings'));
})->name('coming-soon');

// 2. Dynamic Homepage Route
Route::get('/', [HomeController::class, 'index'])->name('home');

// 3. Alternate Home Route
Route::get('/home', function () {
    return redirect('/', 301);
});

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/admin/pages/upload-image', [PageController::class, 'uploadImage'])->name('pages.upload-image');
});

// CUSTOMER AUTHENTICATION & FRONT-END DASHBOARD ROUTES
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login']);

    Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);

    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Customer Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/dashboard', [CustomerAccountController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [CustomerAccountController::class, 'orders'])->name('orders');
        Route::get('/orders/{order_number}', [CustomerAccountController::class, 'orderDetail'])->name('orders.detail');
        Route::get('/profile', [CustomerAccountController::class, 'profile'])->name('profile');
        Route::put('/profile', [CustomerAccountController::class, 'updateProfile'])->name('profile.update');
    });

    // Handle resending verification email
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'A new verification link has been sent to your email address!');
    })->middleware('throttle:6,1')->name('verification.send');
});

// Handle email verification link click
Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    if (! $request->hasValidSignature()) {
        return redirect()->route('account.dashboard')->withErrors(['email' => 'Invalid or expired verification link.']);
    }

    $user = \App\Models\User::findOrFail($id);

    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        return redirect()->route('account.dashboard')->withErrors(['email' => 'Invalid verification link token.']);
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        event(new \Illuminate\Auth\Events\Verified($user));
    }

    if (! Auth::check()) {
        Auth::login($user);
    }

    return redirect()->route('account.dashboard')->with('status', 'Your email address has been successfully verified!');
})->name('verification.verify');

Route::get('/api/checkout-config', [CheckoutController::class, 'getConfig'])->name('checkout.config');

// 7. Dynamic CMS Pages Catch-All Route
Route::get('/{slug}', [HomeController::class, 'show'])->name('pages.show');