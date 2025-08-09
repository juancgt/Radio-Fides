<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Tablas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categoria',function (Blueprint $table){
            $table->increments('id');
            $table->string('codigo')->nullable();
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('estado')->default("A");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });
        
        //\DB::update("ALTER TABLE categoria AUTO_INCREMENT = 1000");

        Schema::create('entrevistado',function (Blueprint $table){
            $table->increments('id');
            $table->string('nombre');
            $table->string('paterno')->nullable();
            $table->string('materno')->nullable();
            $table->string('telefono')->nullable();
            $table->string('institucion')->nullable();
            $table->string('cargo')->nullable();
            $table->string('estado')->default("A");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('nota',function (Blueprint $table){
            $table->increments('id');
            $table->string('titulo');
            $table->longText('descripcion')->nullable();
            $table->date('fecha_entrevista')->nullable();
            $table->integer('id_categoria')->unsigned();
            $table->integer('id_entrevistado')->unsigned();
            $table->string('lugar')->nullable();
            $table->string('estado')->default("A");
            $table->integer('id_usuario')->unsigned();
            $table->timestamps();

            $table->foreign('id_categoria')->references('id')->on('categoria')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('id_entrevistado')->references('id')->on('entrevistado')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
        });


        Schema::create('archivo',function (Blueprint $table){
            $table->increments('id');
            $table->string('ruta');
            $table->string('nombre');
            $table->integer('id_usuario')->unsigned();
            $table->integer('id_nota')->unsigned();
            $table->timestamps();

            $table->foreign('id_usuario')->references('id')->on('users')
                ->onUpdate('cascade')->onDelete('cascade');
                
            $table->foreign('id_nota')->references('id')->on('nota')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
