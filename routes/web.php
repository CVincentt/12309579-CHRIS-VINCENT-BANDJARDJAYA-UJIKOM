<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\ItemController as StaffItemController;
use App\Http\Controllers\Staff\LendingController as LendingController;
use App\Http\Controllers\Staff\UserController as StaffUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Admin Items
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::resource('items', ItemController::class)->except(['show']);
    Route::get('items/{item}/lendings', [ItemController::class, 'lendingDetails'])->name('items.lending-details');

    // Admin Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::resource('users', UserController::class)->except(['show']);

    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getRealtimeStats'])->name('dashboard.stats');

    // Admin Export
    Route::get('/categories/export', [CategoryController::class, 'exportExcel'])->name('categories.export');
    Route::get('/users/export', [UserController::class, 'exportExcel'])->name('users.export');
    Route::get('/items/export', [ItemController::class, 'exportExcel'])->name('items.export');
    Route::get('/lendings/export', [LendingController::class, 'exportExcel'])->name('lendings.export');
    Route::get('/categories/export', [CategoryController::class, 'exportExcel'])->name('categories.export');
});



Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {

    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [StaffDashboardController::class, 'stats'])->name('dashboard.stats');

    Route::get('/items', [StaffItemController::class, 'index'])->name('items.index');
    Route::get('items/{item}/lendings', [ItemController::class, 'lendingDetails'])->name('items.lending-details');

    Route::get('lendings/export', [LendingController::class, 'exportExcel'])->name('lendings.export');
    Route::get('lendings/{lending}/return', [LendingController::class, 'returnForm'])->name('lendings.return.form');
    Route::put('lendings/{lending}/return', [LendingController::class, 'markAsReturned'])->name('lendings.return');
    Route::resource('lendings', LendingController::class)->except(['edit', 'update']);

    Route::get('users/edit', [StaffUserController::class, 'edit'])->name('users.edit');
    Route::put('users/update', [StaffUserController::class, 'update'])->name('users.update');
    Route::get('users/export', [StaffUserController::class, 'export'])->name('users.export');
});
