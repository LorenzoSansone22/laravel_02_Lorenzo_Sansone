<?php

use Illuminate\Support\Facades\Route;


$movies = [
    ['id' => 1, 'title' => 'Inception', 'director' => 'Christopher Nolan', 'year' => 2010, 'plot' => 'Un ladro che ruba segreti attraverso i sogni.'],
    ['id' => 2, 'title' => 'Pulp Fiction', 'director' => 'Quentin Tarantino', 'year' => 1994, 'plot' => 'Le vite di due sicari, un pugile e una coppia di banditi si intrecciano.'],
    ['id' => 3, 'title' => 'Interstellar', 'director' => 'Christopher Nolan', 'year' => 2014, 'plot' => 'Un gruppo di astronauti viaggia attraverso un wormhole alla ricerca di una nuova casa per l’umanità.'],
];




Route::get('/', function () use ($movies) {
    return view('homepage', ['movies' => $movies]);
})->name('home');

Route::get('/chi-siamo', function () {
    return view('about');
})->name('chi.siamo');

Route::get('/servizi', function () {
    return view('services');
})->name('servizi');


Route::get('/film/{id}', function ($id) use ($movies) {
    
    foreach ($movies as $movie) {
        if ($movie['id'] == $id) {
            return view('detail', ['movie' => $movie]);
        }
    }

    abort(404);
})->name('film.detail');