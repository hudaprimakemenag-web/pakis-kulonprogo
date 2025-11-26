<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenerateController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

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

// Route::get('/', [HomePageController::class, 'index'])->name('homePage.index');
Route::get('/', [AuthController::class, 'showLoginForm'])->name('auth.showLoginForm');
Route::get('/getSekolah', [HomePageController::class, 'getSekolah'])->name('homePage.getSekolah');
Route::post('/login', [HomePageController::class, 'login'])->name('homePage.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/save', [HomePageController::class, 'save'])->name('homePage.save');
Route::get('/sendDailyReminder', [CronController::class, 'sendDailyReminder'])->name('cron.sendDailyReminder');
Route::get('/syncData', [CronController::class, 'syncData'])->name('cron.syncData');

Route::resource('dashboard', DashboardController::class)->middleware('cekLogin');
Route::resource('report', ReportController::class)->middleware('cekLogin');
Route::resource('user', UserController::class)->middleware('cekLogin');
Route::resource('master', MasterController::class)->middleware('cekLogin');
Route::resource('institution', InstitutionController::class)->middleware('cekLogin');
Route::resource('agenda', AgendaController::class)->middleware('cekLogin');
Route::resource('generate', GenerateController::class)->middleware('cekLogin');

Route::get('/db-test', function () {
    try {
        DB::connection()->getPdo();
        return "✅ Database connected: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return "❌ Tidak bisa konek DB. Error: " . $e->getMessage();
    }
});
