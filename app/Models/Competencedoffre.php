<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competencedoffre extends Model
{
    use HasFactory;

    protected $fillable = [
        'offre_emploi_id',
        'competence_id'

    ];

    public function offreEmploi()
    {
        return $this->belongsTo('App\Models\OffreEmploi');
    }

    public function competence()
    {
        return $this->belongsTo('App\Models\Competence');
    }

}
