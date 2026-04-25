<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SinhVienController;

Route::get('/', [SinhVienController::class, 'index'])->name('sinhvien.index');
Route::get('/sinhvien/create', [SinhVienController::class, 'create'])->name('sinhvien.create');
Route::post('/sinhvien', [SinhVienController::class, 'store'])->name('sinhvien.store');
Route::get('/sinhvien/{id}/edit', [SinhVienController::class, 'edit'])->name('sinhvien.edit');
Route::put('/sinhvien/{id}', [SinhVienController::class, 'update'])->name('sinhvien.update');
Route::delete('/sinhvien/{id}', [SinhVienController::class, 'destroy'])->name('sinhvien.destroy');

// Routes cho Điểm
use App\Http\Controllers\DiemController;
Route::get('/sinhvien/{student_id}/diem/create', [DiemController::class, 'create'])->name('diem.create');
Route::post('/sinhvien/{student_id}/diem', [DiemController::class, 'store'])->name('diem.store');
Route::get('/diem/{id}/edit', [DiemController::class, 'edit'])->name('diem.edit');
Route::put('/diem/{id}', [DiemController::class, 'update'])->name('diem.update');
Route::delete('/diem/{id}', [DiemController::class, 'destroy'])->name('diem.destroy');
