<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FakultasDashboardController;
use App\Http\Controllers\Api\GjmController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\SurveyResponseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Survei Kepuasan FSTI ITK
|--------------------------------------------------------------------------
| Menggunakan middleware 'web' agar session autentikasi dan cookie login
| dapat diakses secara mulus oleh Mahasiswa, Dosen, GJM, dan Dekanat.
*/

Route::middleware('web')->group(function () {
    // 1. AUTENTIKASI (Mahasiswa via NIM, Tendik/Dosen/GJM/Fakultas via NIP/Email)
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // 2. MODUL PENGISIAN SURVEI (Responden: Mahasiswa, Tendik, Dosen, Mitra)
    Route::prefix('survei')->group(function () {
        Route::get('/aktif', [SurveyResponseController::class, 'listActive']);
        Route::get('/detail/{slug}', [SurveyResponseController::class, 'getSurveyDetail']);
        Route::post('/{id}/submit', [SurveyResponseController::class, 'submitSurvey']);
        Route::get('/transparansi-tindak-lanjut', [SurveyResponseController::class, 'getTransparansiTindakLanjut']);
    });

    // 3. MODUL GUGUS JAMINAN MUTU (GJM)
    Route::prefix('gjm')->group(function () {
        // Kelola Periode Survei
        Route::get('/periode', [GjmController::class, 'getPeriode']);
        Route::post('/periode', [GjmController::class, 'storePeriode']);
        Route::put('/periode/{id}', [GjmController::class, 'updatePeriodeStatus']);

        // Kelola Kuesioner & Butir Pertanyaan
        Route::get('/kuisioner', [GjmController::class, 'getKuisioner']);
        Route::post('/kuisioner', [GjmController::class, 'storeKuisioner']);
        Route::get('/pertanyaan', [GjmController::class, 'getPertanyaan']);
        Route::post('/pertanyaan', [GjmController::class, 'storePertanyaan']);
        Route::post('/kuisioner/{id}/pertanyaan', [GjmController::class, 'storePertanyaan']);
        Route::put('/pertanyaan/{id}', [GjmController::class, 'updatePertanyaan']);
        Route::delete('/pertanyaan/{id}', [GjmController::class, 'deletePertanyaan']);
        Route::post('/pertanyaan/reorder', [GjmController::class, 'reorderPertanyaan']);

        // Analisis Statistik (Validitas Pearson & Reliabilitas Cronbach's Alpha)
        Route::get('/analytics/uji-statistik/{kuisionerId}', [GjmController::class, 'getUjiStatistik']);
        
        // BI Dashboard GJM
        Route::get('/analytics/dashboard', [GjmController::class, 'getAnalyticsDashboard']);

        // Rekomendasi Tindak Lanjut Manajemen
        Route::get('/tindak-lanjut', [GjmController::class, 'getTindakLanjut']);
        Route::post('/tindak-lanjut', [GjmController::class, 'storeTindakLanjut']);
    });

    // 4. MODUL PIMPINAN FAKULTAS / DEKANAT (Business Intelligence & Evaluasi Tindak Lanjut)
    Route::prefix('fakultas')->group(function () {
        // View-Only BI Dashboard
        Route::get('/dashboard', [FakultasDashboardController::class, 'getDashboard']);
        
        // Evaluasi & Update Status Rekomendasi Tindak Lanjut
        Route::put('/tindak-lanjut/{id}/status', [FakultasDashboardController::class, 'updateStatusTindakLanjut']);

        // Daftar & Download Laporan Resmi PDF
        Route::get('/laporan', [FakultasDashboardController::class, 'getLaporanList']);
    });

    // 5. MODUL LAPORAN RESMI SURVEI (Khusus GJM yang dapat mengunduh dokumen laporan)
    Route::prefix('laporan')->group(function () {
        Route::get('/download-report', [LaporanController::class, 'downloadReport']);
        Route::get('/template/download', [LaporanController::class, 'downloadReport']);
    });

    // Legacy resource mahasiswa
    Route::apiResource('mahasiswa', MahasiswaController::class);
});
