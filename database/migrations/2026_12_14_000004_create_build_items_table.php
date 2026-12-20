<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// vazebni tabulka sestava - dil (M:N)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('build_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('build_id');
            $table->foreign('build_id')->on('builds')->references('id')->onDelete('cascade');

            $table->unsignedBigInteger('component_id');
            $table->foreign('component_id')->on('components')->references('id');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('build_items');
    }
};
