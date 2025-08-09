<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    protected $table="nota";
    protected $fillable = [
        'id',
        'titulo',
        'descripcion',
        'fecha_entrevista',
        'id_categoria',
        'id_entrevistado',
        'id_usuario'
    ];
    public function categoria()
    {
        return $this->belongsTo('App\Categoria','id_categoria');
    }
    public function entrevistado()
    {
        return $this->belongsTo('App\Entrevistado','id_entrevistado');
    }
    public function usuario()
    {
        return $this->belongsTo('App\User','id_usuario');
    }
    public function archivo()
    {
        return $this->hasMany('App\Archivo','id_nota');
    }
}
