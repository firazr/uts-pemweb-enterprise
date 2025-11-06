<?php
use Illuminate\Support\Facades\Route;
Route::view('/', 'soal1');   

Route::view('/soal1', 'soal1');
Route::view('/soal2', 'soal2');
Route::redirect('/', '/soal1'); 
