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
        Schema::create('prilogs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->boolean('vidliv')->default(false);
            $table->string('path')->nullable();
            $table->string('url', 2048)->nullable();
            $table->foreignUlid('dosie_id')->constrained('dosies')->cascadeOnDelete();
            $table->foreignUlid('tip_id')->nullable()->constrained('tips')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prilogs');
    }
};
