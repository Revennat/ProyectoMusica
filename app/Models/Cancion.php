<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use app\Models\Cantante;

class Cancion extends Model
{
    protected $table = 'canciones';

    protected $fillable = [
        'nombre',
        'cantante_id',
        'duracion',
    ];
    

    public function cantante(){
        return $this->belongsTo(Cantante::class, 'cantante_id', 'id');
    }
}


