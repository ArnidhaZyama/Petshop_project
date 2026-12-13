<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExpiryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\ProductBatchController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\PetshopAddressController;
use App\Http\Controllers\Customer\ProductCatalogController;
use App\Http\Controllers\Customer\ProductDetailController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Courier\OrderController as CourierOrderController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\StaffController;
use App\Http\Controllers\Owner\CustomerController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



// Halaman utama website
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'owner') {
            return redirect()->route('owner.dashboard');
        }

        if ($role === 'courier') {
            return redirect()->route('courier.pesanan.index');
        }

        if ($role === 'customer') {
            return redirect()->route('customer.beranda');
        }
    }

    return redirect()->route('customer.beranda');
})->name('home');

// Halaman khusus Kurir
    Route::middleware('role:courier')
        ->prefix('kurir')
        ->name('courier.')
        ->group(function () {

            Route::get('/pesanan', [CourierOrderController::class, 'index'])
                ->name('pesanan.index');

            Route::patch('/pesanan/{id}/ambil', [CourierOrderController::class, 'pickup'])
                ->whereNumber('id')
                ->name('pesanan.pickup');
        });

// Halaman khusus Owner
    Route::middleware('role:owner')
        ->prefix('owner')
        ->name('owner.')
        ->group(function () {

            Route::get('/dashboard', [OwnerDashboardController::class, 'index'])
                ->name('dashboard');
            
            Route::get('/laporan/export', [OwnerDashboardController::class, 'exportCsv'])
                ->name('laporan.export');
                        
            Route::resource('staff', StaffController::class)
                ->except(['show']);
            
            Route::get('/customers', [CustomerController::class, 'index'])
                ->name('customers.index');
        });

// Login dan Registrasi
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// ==========================================
// HALAMAN PUBLIK (GUEST DAN CUSTOMER)
// ==========================================

Route::get('/beranda', [HomeController::class, 'index'])
    ->name('customer.beranda');

Route::get('/produk', [ProductCatalogController::class, 'index'])
    ->name('customer.produk.index');

Route::get('/produk/{product}', [ProductDetailController::class, 'show'])
    ->name('customer.produk.show');

// Tentang Kami
Route::get('/tentang-kami', function () {
    return view('customer.tentang');
})->name('customer.tentang');

// Alamat Petshop
Route::get('/alamat-petshop', [PetshopAddressController::class, 'index'])
    ->name('customer.alamat-petshop');

// Halaman yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Halaman khusus Admin
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // Manajemen Pesanan
            Route::get('/pesanan', [AdminOrderController::class, 'index'])
                ->name('pesanan.index');

            // CRUD Manajemen Kategori
            Route::resource('kategori', CategoryController::class)
                ->except(['show']);

            // Detail Pesanan
            Route::get('/pesanan/{id}', [AdminOrderController::class, 'show'])
                ->whereNumber('id')
                ->name('pesanan.show');

            // Simpan Informasi Pengiriman
            Route::patch('/pesanan/{id}/pengiriman', [
                AdminOrderController::class,
                'updateShipping',
            ])->whereNumber('id')->name('pesanan.updateShipping');

            // Update Status Pesanan
            Route::patch('/pesanan/{id}/status', [
                AdminOrderController::class,
                'updateStatus',
            ])->whereNumber('id')->name('pesanan.updateStatus');

            // Persetujuan pesanan COD
            Route::patch('/pesanan/{id}/cod/setujui', [
                AdminOrderController::class,
                'approveCod',
            ])->whereNumber('id')->name('pesanan.approveCod');

            // Penolakan pesanan COD
            Route::patch('/pesanan/{id}/cod/tolak', [
                AdminOrderController::class,
                'rejectCod',
            ])->whereNumber('id')->name('pesanan.rejectCod');

            // CRUD Manajemen Produk
            Route::resource('produk', ProductController::class)
                ->except(['show'])
                ->parameters(['produk' => 'product']);

            // CRUD Manajemen Persediaan Produk
            Route::resource('batch', ProductBatchController::class)
                ->except(['show']);

            // CRUD Kedaluwarsa
            Route::get('/kedaluwarsa', [ExpiryController::class, 'index'])
                ->name('kedaluwarsa.index');

            // Verifikasi Pembayaran
            Route::get('/pembayaran', [
                PaymentVerificationController::class,
                'index',
            ])->name('pembayaran.index');

            Route::get('/pembayaran/{id}', [
                PaymentVerificationController::class,
                'show',
            ])->whereNumber('id')->name('pembayaran.show');

            Route::patch('/pembayaran/{id}/setujui', [
                PaymentVerificationController::class,
                'approve',
            ])->whereNumber('id')->name('pembayaran.approve');

            Route::patch('/pembayaran/{id}/tolak', [
                PaymentVerificationController::class,
                'reject',
            ])->whereNumber('id')->name('pembayaran.reject');

            Route::patch('/pesanan/{id}/cod/konfirmasi-pembayaran', [
                OrderController::class,
                'confirmCodPayment',
            ])->whereNumber('id')->name('pesanan.confirmCodPayment');

            // Moderasi Ulasan Pelanggan
            Route::get('/ulasan', [AdminReviewController::class, 'index'])
                ->name('ulasan.index');

            Route::delete('/ulasan/{id}', [AdminReviewController::class, 'destroy'])
                ->whereNumber('id')
                ->name('ulasan.destroy');

        });

    // Halaman khusus Customer
    Route::middleware('role:customer')->group(function () {

        // Notifikasi Pelanggan
        Route::get('/notifikasi', [NotificationController::class, 'index'])
            ->name('customer.notifikasi.index');

        Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])
            ->name('customer.notifikasi.baca-semua');

        Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])
            ->name('customer.notifikasi.baca');

        // Keranjang Belanja
        Route::get('/keranjang', [CartController::class, 'index'])
            ->name('customer.keranjang.index');

        Route::post('/keranjang', [CartController::class, 'store'])
            ->name('customer.keranjang.store');

        Route::patch('/keranjang/{cart}', [CartController::class, 'update'])
            ->name('customer.keranjang.update');

        Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])
            ->name('customer.keranjang.destroy');

        // Alamat Pengiriman
        Route::resource('alamat', AddressController::class)
            ->except(['show'])
            ->names('customer.alamat');

        Route::patch('/alamat/{alamat}/utama', [AddressController::class, 'setDefault'])
            ->name('customer.alamat.default');

        // Checkout dan Pesanan
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('customer.checkout.index');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('customer.checkout.store');

        Route::get('/checkout/berhasil/{order}', [CheckoutController::class, 'success'])
            ->name('customer.checkout.success');

        // Riwayat dan Detail Pesanan
        Route::get('/pesanan', [CustomerOrderController::class, 'index'])
            ->name('customer.pesanan.index');

        Route::get('/pesanan/{id}', [CustomerOrderController::class, 'show'])
            ->whereNumber('id')
            ->name('customer.pesanan.show');

        // Konfirmasi Penerimaan Pesanan
        Route::patch('/pesanan/{id}/terima', [
            CustomerOrderController::class,
            'confirmReceived',
        ])->whereNumber('id')->name('customer.pesanan.confirmReceived');
                // Ulasan Produk
        Route::post('/pesanan/{id}/ulasan', [ReviewController::class, 'store'])
            ->whereNumber('id')
            ->name('customer.ulasan.store');

        Route::put('/ulasan/{id}', [ReviewController::class, 'update'])
            ->whereNumber('id')
            ->name('customer.ulasan.update');

        // Pembayaran
        Route::get('/pesanan/{order}/pembayaran', [
            PaymentController::class,
            'show',
        ])->name('customer.pembayaran.show');

        Route::post('/pesanan/{order}/pembayaran', [
            PaymentController::class,
            'store',
        ])->name('customer.pembayaran.store');

        // Upload Bukti Pembayaran
        Route::post('/pesanan/{order}/pembayaran/bukti', [
            PaymentController::class,
            'uploadProof',
        ])->name('customer.pembayaran.upload');


    });

});