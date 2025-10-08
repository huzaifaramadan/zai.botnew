<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/profil', function () {
    return view('profil' , ['nss' => '1234567890'] , ['npsn' => '20233654']);
});
Route::get('/eskul', function () {
    return view('eskul');
});
Route::get('/galery', function () {
    return view('galery');
});
Route::get('/news', function () {
    return view('news' , [ 'berita1' => 'Pihak AHM, PT Daya Adicipta Motora berfoto bersama Duta Safety Riding SMKN 4 Tasikmalaya usai penyematan helm oleh pihak AHM dan PT Daya Adicipta Motora, Senin, 20 Mei 2024. (Fitriah Widayanti/Radartasik.id)'] , [ 'berita2' => 'Kapolsek Cibeureum, AKP Sumarna memberikan penyuluhan kepada siswa SMKN 4 Kota Tasikmalaya tentang bahaya narkoba dan kenakalan remaja di aula sekolah setempat, Rabu (22/5/2024). (Foto: Istimewa)'] , );
});
