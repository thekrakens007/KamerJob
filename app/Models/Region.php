<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
];

public function offreEmplois()
{
    return $this->hasManyThrough(
        OffreEmploi::class,
        Localite::class,
        'region_id', // clé étrangère sur la table sous_categories
        'localite_id', // clé étrangère sur la table offre_emplois
        'id', // clé primaire sur la table categories
        'id' // clé primaire sur la table sous_categories
    );    }
    public function localites()
    {
        return $this->hasMany('App\Models\Localite');
    }
}
