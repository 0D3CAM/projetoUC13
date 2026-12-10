<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registro', function(Blueprint $table){
            $table->increments('id');
            $table->string('nomeEvento');
            $table->date('dataEvento');
            $table->longText('descricao');
            $table->decimal('valorCache');
            $table->longText('riderCamarim');
            $table->timestamps();
        });
    }/*inteiro: integer
       real: decimal ou float
       texto:string
    */
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registro');
    }
};
