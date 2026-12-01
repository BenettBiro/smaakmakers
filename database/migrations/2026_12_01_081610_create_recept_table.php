<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\ForeignIdColumnDefinition;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recept', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keuken_id')->constrained('keuken')->cascadeOnDelete();
            $table->string('titel');
            $table->string('inleiding');
            $table->integer('bereidingstijd');
            $table->integer('aantal_personen');
            $table->integer('kosten_pp');
            $table->string('bron')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recept');
    }
};
