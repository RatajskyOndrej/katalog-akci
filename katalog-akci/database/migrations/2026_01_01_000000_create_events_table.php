<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Vytvoří tabulku akcí a všechny povinné sloupce.
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location');
            $table->dateTime('starts_at');
            $table->unsignedInteger('capacity');
            $table->boolean('published')->default(false);
            $table->timestamps();

            // Index urychluje hledání budoucích publikovaných akcí.
            $table->index(['published', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
