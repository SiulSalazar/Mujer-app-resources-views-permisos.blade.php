<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firmas', function ($collection) {
            $collection->id(); // crea _id tipo ObjectId
            $collection->objectId('funcionario_peticion'); // referencia a funcionarios
            $collection->objectId('historial_id'); // referencia a historial
            $collection->string('firma'); // ruta o datos de la firma
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('firmas');
    }
}
