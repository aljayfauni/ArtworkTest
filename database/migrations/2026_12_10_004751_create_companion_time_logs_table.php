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
       Schema::create('companion_time_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('artwork_id');
            $table->string('item_code')->nullable();
            $table->string('rfa_reference')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->string('action'); // start, pause, resume, finish
            $table->string('action_taken')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companion_time_logs');
    }
};
