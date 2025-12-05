<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrMaintenanceController;
use App\Http\Controllers\PublicPerangkatController;
use App\Http\Controllers\PublicMaintenanceController;
use App\Models\Perangkat;
use App\Http\Controllers\ExportController;
use App\Filament\Exports\MutasiResumeExport;
// use Illuminate\Support\Facades\Artisan;


Route::get('/', function () {
    return redirect('/admin');
});
Route::get('/perangkat/{perangkat}', [PublicPerangkatController::class, 'show'])
    ->name('public.perangkat.show');

Route::get('/maintenance/{riwayat}', [PublicMaintenanceController::class, 'show'])
    ->name('public.maintenance.show');

Route::get('/cetak-semua-stiker', [PublicPerangkatController::class, 'cetakSemuaStiker'])
    ->name('cetak.semua.stiker');

Route::get('/cetak/stiker/{perangkat}', [PublicPerangkatController::class, 'cetakSatu'])
    ->name('cetak.satu.stiker');

Route::get('/export/perangkat-resume/excel', [ExportController::class, 'exportPerangkatResumeExcel'])
    ->name('export.perangkat.resume.excel')
    ->middleware('auth');

Route::get('/export/perangkat-resume/pdf', [ExportController::class, 'exportPerangkatResumePdf'])
    ->name('export.perangkat.resume.pdf')
    ->middleware('auth');
Route::get('/export/mutasi/resume-pdf', [ExportController::class, 'exportMutasiResumePdf'])
    ->name('mutasi.resume.pdf')
    ->middleware('auth');

Route::get('/export/peminjaman/resume-pdf', [ExportController::class, 'exportPeminjamanResumePdf'])
    ->name('peminjaman.resume.pdf')
    ->middleware('auth');

Route::get('/export/penarikan/resume-pdf', [ExportController::class, 'exportPenarikanResumePdf'])
    ->name('penarikan.resume.pdf')
    ->middleware('auth');

Route::model('perangkat', Perangkat::class);

// Route::get('/test-reminder-h3', function () {
//     Artisan::call('peminjaman:reminder-h3');
//     return nl2br(Artisan::output());
// });

// Route::get('/test-schedule-list', function () {
//     Artisan::call('schedule:list');
//     return '<pre>' . e(Artisan::output()) . '</pre>';
// });