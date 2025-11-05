<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function ($collection) {
            $collection->id(); // crea _id tipo ObjectId
            $collection->objectId('funcionario_reporta'); // referencia a funcionarios
            $collection->objectId('modulo_reporta'); // referencia a modulos
            $collection->objectId('estado_id'); // referencia a estados
            $collection->string('descripcion');
            $collection->objectId('historial_id'); // referencia a estados
            $collection->json('imagenes')->nullable(); // array de referencias a imagenes
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
