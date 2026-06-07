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
        Schema::create('istrazuvacs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('ime');
            $table->string('prezime');
            $table->boolean('e_student')->default(true);
            $table->integer('indeks')->unsigned()->nullable()->unique();
            $table->string('titula')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('istrazuvacs');
    }
};
