<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    protected $table="archivo";
    protected $fillable =
        [
            "id",
            "ruta",
            "nombre",
            "materno",
            "id_usuario",
            "id_nota"
        ];

    public function nota()
    {
        return $this->belongsTo('App\Nota','id_nota');
    }
}
