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
        Schema::create('dosie_mentor', function (Blueprint $table) {
            $table->foreignUlid('dosie_id')->constrained('dosies')->cascadeOnDelete();
            $table->foreignUlid('mentor_id')->constrained('mentors')->cascadeOnDelete();
            $table->primary(['dosie_id', 'mentor_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosie_mentor');
    }
};
