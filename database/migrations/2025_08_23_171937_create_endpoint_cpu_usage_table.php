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
        Schema::create('endpoint_cpu_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cpu_id')->constrained('endpoint_cpus')->cascadeOnDelete();
            $table->unsignedInteger('core_index'); // 0,1,2,...
            $table->decimal('usage_percent', 5, 2)->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endpoint_cpu_usages');
    }
};
