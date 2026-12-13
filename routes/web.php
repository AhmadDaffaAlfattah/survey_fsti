<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Survei Kepuasan FSTI ITK
|--------------------------------------------------------------------------
*/

// 1. Akses Utama Langsung Dialihkan ke Halaman Login
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// 2. Gateway Pemilihan Peran & Halaman Login Terpisah (3 Peran)
Route::get('/login', function (Request $request) {
    if (Auth::check()) {
        $user = Auth::user();
        return match ($user->role->kode_role ?? 'mahasiswa') {
            'fakultas' => redirect('/fakultas'),
            'gjm' => redirect('/gjm'),
            default => redirect('/responden'),
        };
    }

    $role = $request->query('role');
    if ($role && in_array($role, ['fakultas', 'gjm', 'responden', 'admin', 'pengelola', 'mahasiswa', 'dosen', 'tendik', 'mitra'])) {
        $mappedRole = match($role) {
            'fakultas', 'admin' => 'fakultas',
            'gjm' => 'gjm',
            default => 'responden',
        };
        return view('auth.login', ['role' => $mappedRole]);
    }

    return view('auth.gateway');
})->name('login');

Route::get('/login/fakultas', function () {
    if (Auth::check()) return redirect()->route('login');
    return view('auth.login', ['role' => 'fakultas']);
})->name('login.fakultas');

Route::get('/login/gjm', function () {
    if (Auth::check()) return redirect()->route('login');
    return view('auth.login', ['role' => 'gjm']);
})->name('login.gjm');

Route::get('/login/responden', function () {
    if (Auth::check()) return redirect()->route('login');
    return view('auth.login', ['role' => 'responden']);
})->name('login.responden');

// Alias untuk kompatibilitas tautan lama
Route::get('/login/pengelola', function () {
    return redirect()->route('login.fakultas');
})->name('login.pengelola');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Halaman Responden (Mahasiswa & Dosen)
Route::get('/responden', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    $role = Auth::user()->role->kode_role ?? 'mahasiswa';
    if ($role === 'fakultas' || $role === 'admin' || $role === 'pengelola') {
        return redirect()->route('fakultas');
    } elseif ($role === 'gjm') {
        return redirect()->route('gjm');
    }
    return view('responden.index');
})->name('responden');

// 4. Halaman Pimpinan Fakultas / Dekanat FSTI (Business Intelligence)
Route::get('/fakultas', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    $role = Auth::user()->role->kode_role ?? 'mahasiswa';
    // Dashboard dapat diakses oleh Admin Fakultas maupun GJM
    if (!in_array($role, ['fakultas', 'admin', 'pengelola', 'gjm'])) {
        return redirect()->route('responden');
    }
    return view('fakultas.index');
})->name('fakultas');

// 5. Halaman Gugus Jaminan Mutu (GJM)
Route::get('/gjm', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    $role = Auth::user()->role->kode_role ?? 'mahasiswa';
    if (in_array($role, ['fakultas', 'admin', 'pengelola'])) {
        return redirect()->route('fakultas');
    } elseif ($role !== 'gjm') {
        return redirect()->route('responden');
    }
    return view('gjm.index');
})->name('gjm');

// 6. View Terpadu Preview
Route::get('/all-in-one', function () {
    return view('survey_app');
});
