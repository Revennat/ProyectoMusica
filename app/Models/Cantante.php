<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cantante extends Model
{
    protected $table = 'cantantes';

    protected $fillable = [
        'nombre_artistico',
        'fecha_nacimiento',
    ];

    public function canciones()
    {
        return $this->hasMany(Cancion::class, 'cantante_id', 'id');
    }
}
