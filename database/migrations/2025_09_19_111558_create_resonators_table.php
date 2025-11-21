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
        Schema::create('resonators', function (Blueprint $table) {
    $table->id(); // Primary key
    $table->string('foto')->nullable(); // path foto/gambar
    $table->string('nama'); // nama resonator
    $table->string('type')->nullable();
    $table->string('affiliation')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resonators');
    }
};
