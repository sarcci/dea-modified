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
        Schema::create('naseleno_mestos', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('ime', 255);
            $table->foreignUlid('dosie_id')->constrained('dosies')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('naseleno_mestos');
    }
};
