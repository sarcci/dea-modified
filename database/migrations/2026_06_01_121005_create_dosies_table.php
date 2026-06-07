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
        Schema::create('dosies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('inv_broj', 255)->unique();
            $table->integer('reden_broj');
            $table->year('godina');
            $table->foreignUlid('etnicki_predel_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosies');
    }
};
