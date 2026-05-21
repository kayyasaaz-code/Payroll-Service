<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// route dashboard
//  Cek apakah baris ini sudah mengarah ke Controller


Route::get('/dashboard', [DashboardController::class, 'index']) ->name('dashboard') ->middleware('auth');
// kelola karyawan
Route::middleware('auth')->controller(EmployeeController::class)->group(function () {
   Route::get('/karyawan/index', 'index')->name('karyawan.index');//buat menampilkan data karyawan
   Route::get('/karyawan/create', 'create')->name('karyawan.create');// untuk menampilkan form tambah karyawan
   Route::post('/karyawan/store', 'store')->name('karyawan.store');//buat simpan data karyawan baru
   Route::get('/karyawan/edit/{id}', 'edit')->name('karyawan.edit');//buat menampilkan form edit data(editing data) 
   Route::put('/karyawan/update/{id}', 'update')->name('karyawan.update');//untuk menyimpan perbuahan data
   Route::delete('/karyawan/delete/{id}', 'destroy')->name('karyawan.destroy');//ini untuk menghapus data karyawan
   
});

// kelola pengganjian
Route::middleware('auth')->controller(SalaryController::class)->group(function(){
       Route::get('/gaji/index', 'index')->name('gaji.index');
       Route::get('/gaji/create/{employeeId}', 'create')->name('gaji.create');
       Route::post('/gaji/store', 'store')->name('gaji.store');
       Route::get('/gaji/show/{id}', 'show')->name('gaji.show');
       Route::get('/gaji/download/{id}', 'download')->name('gaji.download');
     Route::delete('/gaji/delete/{id}', 'delete')->name('gaji.delete');//ini untuk menghapus data karyawan


});



require __DIR__.'/auth.php';
