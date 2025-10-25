<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Techniciens extends Model
{
    use HasFactory;

    protected $table = 'techniciens'; // nom de la table dans la BDD
    protected $fillable = ['nom', 'prenom', 'speciale'];
}
