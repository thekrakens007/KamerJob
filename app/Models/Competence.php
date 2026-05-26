<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Competence extends Model
{
    use HasFactory;
    protected $table = 'competences';
    protected $fillable = [
        'nom',
         'description',
         'souscategorie_id'
];
protected $foreignKey = 'souscategorie_id';


public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'competence_users', 'user_id', 'competence_id');
    }

public function competencedoffre()
{
    return $this->hasMany('App\OffreEmploiCompetence');
}

// Dans le modèle Competence
public function offreEmplois()
{return $this->belongsToMany(OffreEmploi::class, 'competencedoffres', 'competence_id', 'offre_id');
}
public function souscategories()
    {
        return $this->belongsTo('App\Models\SousCategorie','souscategorie_id');
    }
}
