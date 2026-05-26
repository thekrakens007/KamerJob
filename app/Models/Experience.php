<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;
    protected $fillable=[

        'poste',
        'entreprise',
        'description',
        'date_deb',
        'date_fin',
        'user_id'
     ];

     public function user()
    {
        return $this->belongsTo('App\Models\Users','user_id');
    }
}
