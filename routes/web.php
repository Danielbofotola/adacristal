<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/chambres', [HomeController::class, 'chambres'])->name('chambres');
Route::get('/chambres/{id}', [HomeController::class, 'show'])->name('chambres.show');
Route::get('/galerie', [HomeController::class, 'galerie'])->name('galerie');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/restaurant', [HomeController::class, 'restaurant'])->name('restaurant');
Route::get('/spa', [HomeController::class, 'spa'])->name('spa');
Route::get('/evenements', [HomeController::class, 'evenements'])->name('evenements');
Route::get('/evenements/{id}', [HomeController::class, 'showEvenement'])->name('evenements.show');
Route::get('/evenements/salle/{id}', [HomeController::class, 'salleShow'])->name('evenements.salle.show');
Route::get('/piscine', [HomeController::class, 'piscine'])->name('piscine');
Route::get('/piscine/details', [HomeController::class, 'showPiscineDetails'])->name('piscine.details');
Route::get('/bar', [HomeController::class, 'bar'])->name('bar');
Route::get('/boite-nuit', [HomeController::class, 'boiteNuit'])->name('boite-nuit');

Route::post('/chambres', [ChambreController::class, 'store'])->name('chambres.store');
Route::post('/chambres/{id}/reserver', [HomeController::class, 'reserverChambre'])->name('chambres.reserver');
Route::post('/evenements/{id}/participer', [HomeController::class, 'participerEvenement'])->name('evenements.participer');
Route::post('/piscine/reserver', [HomeController::class, 'reserverPiscine'])->name('piscine.reserver');
Route::post('/contact/envoyer', [HomeController::class, 'envoyerMessage'])->name('contact.envoyer');