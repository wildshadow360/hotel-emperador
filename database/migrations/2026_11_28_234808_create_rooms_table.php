<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->unsignedTinyInteger('floor')->default(1);
            $table->string('type', 40); // simple, doble, matrimonial, suite
            $table->decimal('price_per_night', 8, 2);
            $table->string('status', 30)->default('disponible'); // disponible, ocupada, limpieza, mantenimiento
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};