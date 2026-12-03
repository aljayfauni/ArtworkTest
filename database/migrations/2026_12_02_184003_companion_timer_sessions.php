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
    Schema::create('companion_timer_sessions', function (Blueprint $table) {
    $table->id();
    $table->string('item_code'); // Match the type of your artwork item_code
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('status')->default('idle'); // idle, running, paused, finished
    $table->timestamp('started_at')->nullable();
    $table->unsignedBigInteger('accumulated_seconds')->default(0);
    $table->timestamps();

    // At most one active/current session for each user on each artwork
    $table->unique(['item_code', 'user_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
