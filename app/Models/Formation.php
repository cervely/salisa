<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Formation extends Model
{
    use HasFactory;

    protected $table = 'formation';

    protected $primaryKey = 'id_formation';
    public $timestamps = false;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['label_formation','ecole_formation','ville_formation','pays_formation','anneeDebut_formation','anneeFin_formation','id','dateAjout_formation'];





    public function User(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
