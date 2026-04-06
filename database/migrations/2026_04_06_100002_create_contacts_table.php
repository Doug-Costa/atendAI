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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professional_id')->constrained()->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('wa_jid')->unique();
            $table->string('status')->default('novo'); // novo, ativo, inativo
            $table->integer('sessions_count')->default(0);
            $table->dateTime('last_appointment_at')->nullable();
            $table->dateTime('next_appointment_at')->nullable();
            $table->json('flags')->nullable(); // no_show_count, only_asks_count, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
