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
        Schema::create('endpoint_cpus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('endpoint_id')->constrained('endpoints')->cascadeOnDelete();
            $table->string('manufacturer')->nullable();    // GenuineIntel
            $table->string('model')->nullable();           // Intel(R) Core(TM) i5...
            $table->unsignedInteger('cpu_speed_mhz')->nullable(); // 4400
            $table->unsignedInteger('sockets')->nullable();
            $table->unsignedInteger('cores')->nullable();
            $table->unsignedInteger('cores_per_socket')->nullable();
            $table->unsignedInteger('logical_processors')->nullable();
            $table->boolean('hyperthread')->default(false);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endpoint_cpus');
    }
};
