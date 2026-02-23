<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    // Ajoute cette ligne pour autoriser l'insertion de ces champs
    protected $fillable = [
        'title',
        'category',
        'image_url',
        'description',
        'client_name'
    ];
}