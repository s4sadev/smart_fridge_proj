<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('alimentos', function (Blueprint $table) {
        $table->id();
        $table->string('nome');           // coluna nome
        $table->integer('quantidade');    // coluna quantidade
        $table->string('unidade_medida'); // coluna unidade de medida
        $table->timestamps();             // created_at e updated_at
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
};
