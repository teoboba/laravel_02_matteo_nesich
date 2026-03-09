<?php

use Illuminate\Support\Facades\Route;

$articoli = [
    ['id' => 1, 'titolo' =>'Viaggio in Giappone', 'contenuto' => 'Esplora i templi antichi di kyoto'],
    ['id' => 2, 'titolo' =>'Road trip negli USA', 'contenuto' => 'Attraversa la Route 66'],
    ['id' => 3, 'titolo' =>'Trekking Monte Bianco', 'contenuto' => 'Scalata del monte'],
];




Route::get('/', function () use ($articoli) {
    return view('welcome', ['articoli' => $articoli]);
})->name('home');

Route::get('/chi-siamo', function () {
    return view('chi-siamo');
})->name('chi-siamo');

Route::get('/servizi', function () {
    return view('servizi');
})->name('servizi');


