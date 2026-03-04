<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CI extends Model
{
    use HasFactory;

    protected $table = 'centre_interet';

    protected $primaryKey = 'id_ci';
    public $timestamps = false;



    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['label_ci','id','dateAjout_ci'];
}
