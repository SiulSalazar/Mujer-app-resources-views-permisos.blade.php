<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActContraseniasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('act_contrasenias', function ($collection) {
            $collection->id(); // crea _id tipo ObjectId
            $collection->objectId('funcionario_actualizado'); // referencia a funcionarios
            $collection->objectId('historial_id'); // referencia a historial
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('act_contrasenias');
    }
}
