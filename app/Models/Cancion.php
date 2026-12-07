<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cantante;

class Cancion extends Model
{
    protected $table = 'canciones';

    protected $fillable = [
        'nombre',
        'cantante_id',
        'duracion',
        'activo',
    ];


    protected function casts(){
        return [
            'duracion' => 'integer',
            'activo' => 'boolean',
        ];
    }


    public function cantante(){
        return $this->belongsTo(Cantante::class, 'cantante_id');
    }
}


