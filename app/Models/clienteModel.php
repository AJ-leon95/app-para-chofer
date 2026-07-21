<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class clienteModel extends Model
{
    use HasFactory;
    protected $table = "clientes";
    protected $primaryKey = "id_cli";
    public $timestamps = true;
    protected $fillable = [
        'nombres',
        'apellidos',
        'telefono_cli'
    ];
    public function casa(){
        return $this->hasMany(casaModel::class, 'propietario', 'id_cli');
    }
}
