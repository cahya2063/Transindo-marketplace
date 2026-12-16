
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\InvoiceController as CustomerInvoiceController;
use App\Http\Controllers\Customer\MarketplaceController;

use App\Http\Controllers\Merchant\InvoiceController;
use App\Http\Controllers\Merchant\MenuController;
use App\Http\Controllers\Merchant\OrderController;
use App\Http\Controllers\Merchant\ProfileController;

// Route untuk pengguna yang belum login
Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

// Route untuk yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard utama untuk mengarahkan ke dashboard
    Route::get('/dashboard', function () {

        $role = auth()->user()->role;

        if ($role === 'merchant') {
            return redirect()->route('merchant.dashboard');
        }

        if ($role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        abort(403);

    })->name('dashboard');

    // Route Merchant
    Route::middleware('role:merchant')
        ->prefix('merchant')
        ->name('merchant.')
        ->group(function () {

        Route::get('/dashboard', function () {
            return view('merchant.dashboard');
        })->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::resource('menus', MenuController::class)
            ->except(['show']);
        
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{id}', [OrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::get('/invoices', [InvoiceController::class, 'index'])
            ->name('invoices.index');

        Route::get('/invoices/{id}', [InvoiceController::class, 'show'])
            ->name('invoices.show');
        });

    // Route Customer
    Route::middleware('role:customer')
        ->prefix('customer')
        ->name('customer.')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('customer.dashboard');
            })->name('dashboard');

            Route::get('/marketplace', [MarketplaceController::class, 'index'])
                ->name('marketplace.index');

            Route::get('/marketplace/{id}', [MarketplaceController::class, 'show'])
                ->name('marketplace.show');
            
            Route::get('/checkout/{merchantId}', [CheckoutController::class, 'create'])
                ->name('checkout.create');

            Route::post('/checkout/{merchantId}', [CheckoutController::class, 'store'])
                ->name('checkout.store');

            Route::get('/orders', [CustomerOrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{id}', [CustomerOrderController::class, 'show'])
                ->name('orders.show');

            // Invoice Customer
            Route::get('/invoices', [CustomerInvoiceController::class, 'index'])
                ->name('invoices.index');

            Route::get('/invoices/{orderId}', [CustomerInvoiceController::class, 'show'])
                ->name('invoices.show');
        });

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
