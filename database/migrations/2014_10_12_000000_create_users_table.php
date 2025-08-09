<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    public function up()
    {
        Schema::create('perfil',function (Blueprint $table){
            $table->increments('id');
            $table->string('nombre');
            $table->string('paterno')->nullable();
            $table->string('materno')->nullable();
            $table->string('ci')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->binary('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('item')->nullable();
            $table->string('estado')->default("A");
            $table->integer('id_perfil')->unsigned();
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('id_perfil')->references('id')->on('perfil')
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
        Schema::dropIfExists('users');
    }
}
