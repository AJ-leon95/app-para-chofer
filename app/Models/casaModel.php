<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class casaModel extends Model
{
    use HasFactory;
    protected $table = "casa";
    protected $primaryKey = "id_casa";
    public $timestamps = true;
    protected $fillable = [
        'lugar_referencia',
        'latitud',
        'longitud',
        'direccion',
        'foto_url',
        'propietario'
    ];
    public function cliente(){
        return $this->belongsTo(clienteModel::class, 'propietario', 'id_cli');
    }
}
