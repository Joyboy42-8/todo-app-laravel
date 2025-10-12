<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tache extends Model
{
    /** @use HasFactory<\Database\Factories\TacheFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        "titre",
        "description",
        "statut",
        "priorite",
        "deadline"
    ];
}
