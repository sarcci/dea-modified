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
        Schema::create('dosie_istrazuvac', function (Blueprint $table) {
            $table->foreignUlid('dosie_id')->constrained('dosies')->cascadeOnDelete();
            $table->foreignUlid('istrazuvac_id')->constrained('istrazuvacs')->cascadeOnDelete();
            $table->primary(['dosie_id', 'istrazuvac_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosie_istrazuvac');
    }
};
