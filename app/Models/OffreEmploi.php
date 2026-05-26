<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffreEmploi extends Model
{

    use HasFactory;
    protected $fillable = [
        'titre',
        'description',
        'salaire',
        'localite_id',
        'user_id',
        'date_publication',
        'souscategorie_id',
        'image',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function localite()
    {
        return $this->belongsTo('App\Models\Localite');
    }

    public function souscategories()
    {
        return $this->belongsTo('App\Models\SousCategorie','souscategorie_id');
    }

    public function competences()
    {
        return $this->belongsToMany(Competence::class, 'competencedoffres', 'offre_id', 'competence_id');
    }
    public function candidatures()
    {
        return $this->hasMany('App\Models\Candidature');
    }

}
