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
        Schema::create('etnicki_predels', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('ime');
            $table->integer('broj');
            $table->foreignUlid('igroorno_podracje_id')->constrained('igroorno_podracjes')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etnicki_predels');
    }
};
