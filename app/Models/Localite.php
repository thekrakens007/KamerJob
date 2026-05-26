<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Localite extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
         'user_id',
];

    public function offreEmplois()
    {
        return $this->hasMany('App\Models\OffreEmploi');
    }
    public function region()
    {
        return $this->belongsTo('App\Models\Region');
    }
}
