<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousCategorie extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
         'description',
         'categorie_id'
];

    public function offreEmplois()
    {
        return $this->hasMany(OffreEmploi::class,'souscategorie_id');
    }

    public function categories()
    {
        return $this->belongsTo('App\Models\Categorie','categorie_id');
    }
    public function competences()
    {
        return $this->hasMany(Competence::class,'souscategorie_id');
    }





    // public function categorie()
    // {
    //     return $this->belongsTo('App\Models\Categorie');
    // }
    public function offreEmploi()
    {
        return $this->hasMany(OffreEmploi::class,'souscategorie_id');
    }
}
