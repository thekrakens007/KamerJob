<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;
    protected $fillable = [
              'nom',
               'description',
               'image',
    ];


    public function sousCategories()
    {
        return $this->hasMany('App\Models\SousCategorie');
    }
    public function offreEmploi()
    {
        return $this->hasManyThrough(
            OffreEmploi::class,
            SousCategorie::class,
            'categorie_id', // clé étrangère sur la table sous_categories
            'souscategorie_id', // clé étrangère sur la table offre_emplois
            'id', // clé primaire sur la table categories
            'id' // clé primaire sur la table sous_categories
        );    }
}
