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
        Schema::create('endpoint_memories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('endpoint_id')->constrained('endpoints')->cascadeOnDelete();
            $table->unsignedBigInteger('total')->nullable();   // in bytes
            $table->unsignedBigInteger('used')->nullable();
            $table->unsignedBigInteger('free')->nullable();
            $table->decimal('usage_percent', 5, 2)->nullable(); // e.g. 50.01
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endpoint_memories');
    }
};
