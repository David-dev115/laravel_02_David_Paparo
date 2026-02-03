<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ServiziController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');


Route::get('/chi-siamo', [PublicController::class, 'chiSiamo'] )->name('chi.siamo');
Route::get('/chi-siamo/dettaglio/{id}', [PublicController::class, 'dettaglio'] )->name('chi.siamo.detail');

Route::get('/servizi', [ServiziController::class, 'servizi'] )->name('service');

// pagina di dettaglio dei servizi
Route::get('/servizi/dettaglio/{segnaposto}' , [ServiziController::class, 'dettaglio'])->name('servizio.detail');


