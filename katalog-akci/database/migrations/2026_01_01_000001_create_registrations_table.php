<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Jedna akce může obsahovat více registrací.
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            // Při odstranění akce odstraníme i její registrace.
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->dateTime('registered_at');
            $table->timestamps();

            // Stejný e-mail se na stejnou akci nesmí přihlásit dvakrát.
            // Na jiné akce se ale přihlásit může.
            $table->unique(['event_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
