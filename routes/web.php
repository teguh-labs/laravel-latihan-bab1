<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;

Route::get('/', [
    AnggotaController::class, 'pengurusInti'
]);

Route::get('/daftar-anggota', function(){
    return view('form_pendaftaran_anggota');
});

Route::post('/proses-pendaftaran', [
    App\Http\Controllers\AnggotaController::class, 'daftar'
]);