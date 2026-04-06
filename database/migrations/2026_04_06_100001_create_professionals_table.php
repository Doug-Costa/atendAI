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
        Schema::create('professionals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialty')->nullable();
            $table->text('description')->nullable();
            $table->text('services_offered')->nullable();
            $table->text('services_not_offered')->nullable();
            $table->text('pricing_info')->nullable();
            $table->text('location_info')->nullable();
            $table->enum('ai_personality', ['acolhedora', 'profissional', 'descontraída'])->default('profissional');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professionals');
    }
};
