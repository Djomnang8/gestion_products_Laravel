<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Routes Admin + Vendeur
Route::middleware(['auth', 'role:vendeur|admin'])->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::post('/orders/{order}/accept', [OrderController::class, 'acceptOrder'])->name('orders.accept');
    Route::post('/orders/{order}/validate', [OrderController::class, 'validateOrder'])->name('orders.validate');
    Route::get('/vendeur/inventory', [ProductController::class, 'inventory'])->name('vendeur.inventory');
    Route::post('/orders/{order}/reject', [OrderController::class, 'rejectOrder'])->name('orders.reject');
});

// Routes Admin uniquement
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.users.toggle');
//    Route::get('/journal', fn() => view('admin.journal', ['journals' => \App\Models\Journal::with('user')->latest()->get()]))->name('admin.journal');
    Route::get('/journal', function () {
    $journals = \App\Models\Journal::with('user')->latest()->paginate(20);
    return view('admin.journal', compact('journals'));
})->name('admin.journal')->middleware('role:admin');

});

// Routes Client
Route::middleware(['auth', 'role:client'])->prefix('client')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'index'])->name('client.dashboard');
    Route::get('/orders', [ClientController::class, 'myOrders'])->name('client.orders');
});
Route::get('/mon-espace', [OrderController::class, 'index'])->middleware(['auth', 'role:client'])->name('client.space');

require __DIR__.'/auth.php';
