<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;
use App\Models\User;

Route::get('/login', function(){
    return view('auth.login');
});

Route::get('/register', function(){
    return view('auth.register');
});

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::get('/logout',[AuthController::class,'logout']);


// ADMIN
Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $users = User::all(); // ambil semua user
        return view('admin.dashboard', compact('users'));
    });
});

// MEKANIK
Route::middleware(['auth','role:mekanik'])->group(function () {
    Route::get('/mekanik/dashboard', function () {
        return view('mekanik.dashboard');
    });
});

// USER
Route::middleware(['auth','role:pelanggan'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    });
});

use App\Http\Controllers\PendaftaranController;
use App\Models\Service;
use App\Models\Pendaftaran;


Route::get('/user/dashboard', function () {
    $pendaftaran = Pendaftaran::with('service')->get();
    return view('user.dashboard', compact('pendaftaran'));
});

Route::middleware(['auth','role:pelanggan'])->group(function () {
    Route::get('/pendaftaran/create', [PendaftaranController::class, 'create']);
    Route::post('/pendaftaran/store', [PendaftaranController::class, 'store']);
});