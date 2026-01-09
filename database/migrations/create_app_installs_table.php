<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_installs', function (Blueprint $table) {
            $table->id();
            $table->string('device_id')->unique();
            $table->enum('platform', ['android', 'ios'])->default('android');
            $table->string('app_version')->nullable();
            $table->timestamp('first_install_at')->useCurrent();
            $table->timestamp('last_open_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_installs');
    }
};
