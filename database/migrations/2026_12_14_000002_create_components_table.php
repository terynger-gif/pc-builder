<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// dily ktere jde vybrat
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('components', function (Blueprint $table) {
            $table->id();

            // FK na kategorii
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->on('categories')->references('id');

            $table->string('manufacturer', 50);   // vyrobce
            $table->string('name', 100);
            $table->unsignedInteger('price');     // v Kc

            // kvuli kompatibilite
            $table->string('socket', 20)->nullable();       // cpu + deska
            $table->string('memory_type', 10)->nullable();  // ram + deska
            $table->unsignedInteger('watts')->nullable();   // spotreba, u zdroje vykon

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('components');
    }
};
