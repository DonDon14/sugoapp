<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = request()->user();

        return match ($user->role) {
            'admin' => redirect('/admin-dashboard'),
            'rider' => redirect('/rider-dashboard'),
            default => redirect('/client-dashboard'),
        };
    })->name('dashboard');

    Route::get('/client-dashboard', function () {
        abort_unless(request()->user()->role === 'client', 403);

        return view('client.dashboard');
    })->name('client.dashboard');

    Route::get('/rider-dashboard', [RequestController::class, 'riderDashboard'])->name('rider.dashboard');

    Route::get('/admin-dashboard', [RequestController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/requests', [RequestController::class, 'adminIndex'])->name('admin.requests.index');
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.update-role');
    Route::patch('/admin/users/{user}/ban', [AdminUserController::class, 'toggleBan'])->name('admin.users.toggle-ban');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/client/requests', [RequestController::class, 'index'])->name('client.requests.index');
    Route::get('/client/requests/create', [RequestController::class, 'create'])->name('client.requests.create');
    Route::get('/client/requests/{request}/edit', [RequestController::class, 'edit'])->name('client.requests.edit');
    Route::get('/requests/{request}', [RequestController::class, 'show'])->name('requests.show');
    Route::post('/client/requests', [RequestController::class, 'store'])->name('client.requests.store');
    Route::patch('/client/requests/{request}', [RequestController::class, 'update'])->name('client.requests.update');
    Route::patch('/client/requests/{request}/cancel', [RequestController::class, 'cancel'])->name('client.requests.cancel');
    Route::post('/rider/requests/{request}/accept', [RequestController::class, 'accept'])->name('rider.requests.accept');
    Route::patch('/rider/requests/{request}/status', [RequestController::class, 'updateStatus'])->name('rider.requests.update-status');
});

require __DIR__.'/auth.php';
