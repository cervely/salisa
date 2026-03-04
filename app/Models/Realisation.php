<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realisation extends Model
{
    use HasFactory;
    protected $table = 'realisation';

    protected $primaryKey = 'id_realisation';
    public $timestamps = false;



    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['label_realisation','desc_realisation','lien_realisation','id','dateAjout_realisation'];




}
