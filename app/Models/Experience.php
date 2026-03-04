<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $table = 'experience';

    protected $primaryKey = 'id_experience';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['label_experience','type_experience','dateDebut_experience','dateFin_experience','ville_experience','pays_experience','contenu_experience','id','dateAjout_experience'];


}
