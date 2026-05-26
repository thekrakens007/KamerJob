<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    use HasFactory;
    protected $fillable = [
        'date_candidature',
        'lettre_motivation',
        'user_id',
        'cv',
        'status',
        'offre_emploi_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function offreEmploi()
    {
        return $this->belongsTo('App\Models\OffreEmploi');
    }

}
