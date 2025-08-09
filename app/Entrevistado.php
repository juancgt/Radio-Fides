<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Entrevistado extends Model
{
    protected $table="entrevistado";
    protected $fillable =
        [
            "id",
            "nombre",
            "paterno",
            "materno",
            "telefono",
            "institucion",
            "estado",
            "id_usuario"
        ];
}
