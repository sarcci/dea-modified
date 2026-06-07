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
        Schema::create('dosie_zbor', function (Blueprint $table) {
            $table->foreignUlid('dosie_id')->constrained('dosies')->cascadeOnDelete();
            $table->foreignUlid('klucen_zbor_id')->constrained('klucen_zbors')->cascadeOnDelete();
            $table->primary(['dosie_id', 'klucen_zbor_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosie_zbor');
    }
};
