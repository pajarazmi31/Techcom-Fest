<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('landing');
    });
    Route::get('/register', function () {
        return view('register');
    })->name('register');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route Terproteksi (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. Dashboard & Fitur Petani
    Route::middleware('role:petani')->prefix('petani')->name('petani.')->group(function () {
        Route::get('/dashboard',  fn() => view('petani.dashboard'))->name('dashboard');
        Route::get('/profile',    fn() => view('petani.profile'))->name('profile');
        Route::get('/harvests',   fn() => view('petani.harvests'))->name('harvests');
        Route::get('/orders',     fn() => view('petani.orders'))->name('orders');
        Route::get('/sales',      fn() => view('petani.sales'))->name('sales');
        Route::get('/assistance', fn() => view('petani.assistance'))->name('assistance');
    });

    // 2. Dashboard & Fitur Pembeli (Tampilan Pertama: Katalog Hasil Tani)
    Route::middleware('role:pembeli')->prefix('pembeli')->name('pembeli.')->group(function () {
        Route::get('/dashboard', fn() => view('pembeli.catalog'))->name('dashboard');
        Route::get('/overview',  fn() => view('pembeli.dashboard'))->name('overview');
        Route::get('/farmers',   fn() => view('pembeli.farmers'))->name('farmers');
        Route::get('/orders',    fn() => view('pembeli.orders.orders'))->name('orders');
        Route::get('/orders/track', function () {
            return view('pembeli.orders.order-tracking');
        })->name('orders.track');
        Route::get('/reviews',   fn() => view('pembeli.orders.reviews'))->name('reviews');
    });

    // 4. Dashboard & Fitur Distributor
    Route::middleware('role:distributor')->prefix('distributor')->name('distributor.')->group(function () {
        Route::get('/dashboard', fn() => view('distributor.dashboard'))->name('dashboard');
        Route::get('/pickups',   fn() => view('distributor.pickups'))->name('pickups');
        Route::get('/shipments', fn() => view('distributor.shipments'))->name('shipments');
        Route::get('/costs',     fn() => view('distributor.costs'))->name('costs');
    });

    // 3. Dashboard & Fitur Pendamping Petani
    Route::middleware('role:pendamping')->prefix('pendamping')->name('pendamping.')->group(function () {
        Route::get('/dashboard', fn() => view('pendamping.dashboard'))->name('dashboard');
        Route::get('/farmers',   fn() => view('pendamping.farmers'))->name('farmers');
        Route::get('/harvests',  fn() => view('pendamping.harvests'))->name('harvests');
        Route::get('/orders',    fn() => view('pendamping.orders'))->name('orders');
        Route::get('/logs',      fn() => view('pendamping.logs'))->name('logs');
    });

    // 5. Dashboard & Halaman Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/orders', function () {
            return view('admin.orders.orders');
        })->name('orders');

        Route::get('/products', function () {
            return view('admin.products.products');
        })->name('products');

        Route::get('/users', function () {
            return view('admin.users.index');
        })->name('users.index');

        // Halaman baru daftar akun berdasarkan role
        Route::get('/users/daftar/{role?}', function ($role = 'semua') {
            $allowedRoles = ['semua', 'petani', 'pembeli', 'distributor', 'pendamping'];

            if (!in_array($role, $allowedRoles)) {
                abort(404);
            }

            return view('admin.users.list', compact('role'));
        })->name('users.list');

        Route::get('/complaints', function () {
            return view('admin.complaints');
        })->name('complaints');

        Route::get('/farmers', function () {
            return view('admin.farmers');
        })->name('farmers');

        Route::get('/reports', function () {
            return view('admin.reports');
        })->name('reports');
    });
});
