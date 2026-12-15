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
        Schema::create('file_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('item_code', 255)->nullable();
            $table->string('rfa_number', 255)->nullable();
            $table->string('client', 255)->nullable();
            $table->text('item_description')->nullable();
            $table->string('file_source', 255)->nullable();
            $table->string('file_source_other', 255)->nullable();
            $table->string('application', 255)->nullable();
            $table->string('color', 255)->nullable();
            $table->text('text_specs')->nullable();
            $table->text('other_specs')->nullable();
            $table->string('image_type', 255)->nullable();

            // Dimensions & Colors (All Strings)
            $table->string('size_spread', 255)->nullable();
            $table->string('size_folded', 255)->nullable();
            $table->string('spread_h', 255)->nullable();
            $table->string('spread_w', 255)->nullable();
            $table->string('spread_l', 255)->nullable();
            $table->string('folded_h', 255)->nullable();
            $table->string('folded_w', 255)->nullable();
            $table->string('folded_l', 255)->nullable();
            $table->integer('number_of_colors')->nullable();

            // Verification & Status
            $table->dateTime('verified_by_date')->nullable();
            $table->string('verified_by', 255)->nullable();
            $table->string('status', 255)->default('pending');

            // Added missing columns from artwork_file_link_temp
            $table->string('mo', 255)->nullable();
            $table->string('customer_code', 255)->nullable();
            $table->string('ao_name', 255)->nullable();
            $table->integer('ao_user_id')->nullable();
            $table->string('file_link', 2048)->nullable();
            $table->string('from_email', 255)->nullable();
            $table->string('to_email', 255)->nullable();
            $table->text('file_info')->nullable();
            $table->text('description')->nullable();

            $table->boolean('is_sent')->default(false);
            $table->boolean('is_opened')->default(false);

            $table->boolean('approved')->nullable();
            $table->integer('revision')->nullable();
            $table->string('retouching', 255)->nullable();
            $table->string('spread_size', 255)->nullable();
            $table->string('folded_size', 255)->nullable();
            $table->string('colors', 255)->nullable();
            $table->integer('num_of_colors')->nullable();
            $table->boolean('re_assigned')->nullable();
            $table->string('client_name', 255)->nullable();

            $table->string('created_by', 250)->nullable();
            $table->string('updated_by', 250)->nullable();
            $table->string('assigned_to_role_id', 250)->nullable();
            $table->string('assigned_to_gd_supervisor', 255)->nullable();
            $table->string('with_lsd', 255)->nullable();
            $table->string('rfa_reference', 255)->nullable();

            $table->text('other_specs1')->nullable();
            $table->text('other_specs2')->nullable();
            $table->text('other_specs3')->nullable();
            $table->text('action_taken')->nullable();
            $table->text('gd_assess')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_verifications');
    }
};
