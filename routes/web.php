<?php
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;


Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
});


Route::get('/berita', [BeritaController::class, 'tampildata']);
Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);

Route::get('/kontak', function () {
    return view('kontak', [
        "title" => "Kontak", 
    ]);
});


Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Dimas Panji",
        "nim" => "13242520015",
        "prodi" => "Teknik Industri",
        "image" => "profile.jpg"
    ]);
});

///retrieve
Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa'); 

///create
Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');  
Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');  

///update
Route::get('/tampildata/{id}', [MahasiswaController::class, 'getmahasiswa'])->name('tampildata');
Route::post('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])->name('editmahasiswa');    

///delete
Route::get('/deletedata/{id}', [MahasiswaController::class, 'deletedata'])->name('deletedata');    



