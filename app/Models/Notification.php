<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'content',
        'date_notif',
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
