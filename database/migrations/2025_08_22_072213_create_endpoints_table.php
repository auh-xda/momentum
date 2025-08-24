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
        Schema::create('endpoints', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->string('hostname');
            $table->string('host_id')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('public_ip')->nullable();
            $table->string('os')->nullable();
            $table->string('os_version')->nullable();
            $table->unsignedBigInteger('uptime')->nullable();
            $table->unsignedBigInteger('boot_time')->nullable();
            $table->string('family')->nullable();
            $table->string('mac_address')->nullable();
            $table->bigInteger('organization_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endpoints');
    }
};
