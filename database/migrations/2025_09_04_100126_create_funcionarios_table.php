<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFuncionariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('funcionarios', function ($collection) {
            $collection->id(); // crea _id tipo ObjectId
            $collection->string('cedula')->unique();
            $collection->string('nombres');
            $collection->string('apellidos');
            $collection->string('firma')->unique();
            $collection->string('usuario_egob')->unique();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('funcionarios');
    }
}
