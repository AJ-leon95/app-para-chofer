<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lugarModel extends Model
{
    use HasFactory;
    protected $table = "lugares";
    protected $primaryKey = "id_lug";
    public $timestamps = true;
    protected $fillable = [
        'nombre',
        'lugar_referencia',
        'latitud_lugar',
        'longitud_lugar'
        ];
}
