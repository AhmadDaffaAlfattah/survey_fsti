<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Survei Kepuasan FSTI ITK
|--------------------------------------------------------------------------
*/

// 1. Landing Page Portal Resmi Kampus FSTI ITK
Route::get('/', function () {
    return view('landing');
})->name('home');

// 2. Halaman Login
Route::get('/login', function () {
    if (Auth::check()) {
        $user = Auth::user();
        return match ($user->role->kode_role ?? 'mahasiswa') {
            'fakultas' => redirect('/fakultas'),
            'gjm' => redirect('/gjm'),
            default => redirect('/responden'),
        };
    }
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Halaman Responden (Mahasiswa & Dosen)
Route::get('/responden', function () {
    return view('responden.index');
})->name('responden');

// 4. Halaman Pimpinan Fakultas / Dekanat FSTI (Business Intelligence)
Route::get('/fakultas', function () {
    return view('fakultas.index');
})->name('fakultas');

// 5. Halaman Gugus Jaminan Mutu (GJM)
Route::get('/gjm', function () {
    return view('gjm.index');
})->name('gjm');

// 6. View Terpadu Preview
Route::get('/all-in-one', function () {
    return view('survey_app');
});
