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
        Schema::create('stap', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recept_id')->constrained('recept')->cascadeOnDelete();
            $table->integer('volgnummer');
            $table->text('beschrijving');
            $table->string('tip')->nullable();
            $table->timestamps();

            $table->unique(['recept_id', 'volgnummer']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stap');
    }
};