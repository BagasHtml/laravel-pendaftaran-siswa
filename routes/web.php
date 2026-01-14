<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\siswaController;
use App\Models\siswa;

Route::get('/siswa', [siswaController::class, 'index'])->name('siswa');
Route::get('/siswa/add', [siswaController::class, 'create'])->name('add');
Route::post('/siswa/add', [siswaController::class, 'create'])->name('add');
Route::post('/siswa/simpan', [siswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/{id}', [siswaController::class, 'show'])->name('siswa.show');
Route::get('/siswa/{id}/edit', [siswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [siswaController::class, 'update'])->name('siswa.update');