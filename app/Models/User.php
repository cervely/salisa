<?php

namespace App\Models;

use App\Models\CI;
use App\Models\Langue;
use App\Models\Profil;
use App\Models\Formation;
use App\Models\Competence;
use App\Models\Experience;
use App\Models\Realisation;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'user';

    protected $primaryKey = 'id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['image','civilite','nom','prenom','ddn','tel','nationalite','adr','pseudo','role','email', 'cleUnique','password','remember_token','dateAjout'  ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password','remember_token',];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = ['email_verified_at' => 'datetime',];

    // protected $timestamps = false;

    // les différentes relations

    public function Formations(): HasMany {
        return $this->hasMany(Formation::class);
    }

    public function Competences(): HasMany
    {
        return $this->hasMany(Competence::class);
    }

    public function CIs(): HasMany
    {
        return $this->hasMany(CI::class);
    }

    public function Experiences(): HasMany
    {
        return $this->hasMany(Experience::class);
    }

    public function Langues(): HasMany
    {
        return $this->hasMany(Langue::class);
    }

    public function Profils(): HasMany
    {
        return $this->hasMany(Profil::class);
    }

    public function Realisations(): HasMany
    {
        return $this->hasMany(Realisation::class);
    }


}

