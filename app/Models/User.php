<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $attributes = [
        'is_active' => false,
    ];
    protected $fillable = [
        'name',
        'email',
        'is_active',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

   // public function competences()
    //{
      //  return $this->belongsToMany('App\Models\Competence');
    //}

    public function competences()
{
    return $this->belongsToMany('App\Models\Competence', 'competence_users');
}


    public function candidatures()
    {
        return $this->hasMany('App\Models\Candidature');
    }

    public function experiences()
    {
        return $this->hasMany('App\Models\Experience');
    }



    public function offreEmplois()
    {
        return $this->hasMany('App\Models\OffreEmploi');
    }

    public function messages()
    {
        return $this->hasMany('App\Models\Message','sender_id');
    }
    public function sent_messages() {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function received_messages() {
        return $this->hasMany(Message::class, 'receiver_id');
    }
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    public function profile()
    {
        return $this->hasOne(Porfile::class);
    }
}
