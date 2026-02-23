<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project; // <--- NE PAS OUBLIER CET IMPORT
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    // On récupère tous les projets enregistrés en base de données
    $projects = Project::all(); 
    
    // On envoie la variable $projects à ta vue home
    return view('pages.home', compact('projects')); 
});

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');