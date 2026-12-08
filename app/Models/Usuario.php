<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $primaryKey = 'ID_Usuario';

    public $timestamps = false;

    protected $fillable = [
        'Nombre_Usuario',
        'Email',
        'Contraseña_Hash',
        'Tipo_Usuario',
        'ID_Dependencia',
        'Nombre_Mostrado',
        'Telefono',
        'Avatar_URL',
        'Estado',
        'Metodo_Registro',
    ];

    protected $hidden = [
        'Contraseña_Hash',
    ];

    public function productor(): HasOne
    {
        return $this->hasOne(Productor::class, 'ID_Usuario', 'ID_Usuario');
    }
}
