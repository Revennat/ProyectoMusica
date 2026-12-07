<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cancion;

class Cantante extends Model
{
    protected $table = 'cantantes';

    protected $fillable = [
        'nombre_artistico',
        'fecha_nacimiento',
        'activo',
    ];

    protected function casts(){
        return [
            'fecha_nacimiento' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function canciones()
    {
        return $this->hasMany(Cancion::class, 'cantante_id', 'id');
    }
}
