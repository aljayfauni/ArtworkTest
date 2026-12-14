<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     //
    //      Schema::create('ao_file_links', function (Blueprint $table) {
    //         $table->id(); // int, auto-incrementing primary key
    //         $table->string('ao_name', 50)->nullable(); // nvarchar(50) Checked
    //         $table->string('ao_user_id', 100)->nullable(); // nvarchar(100) Checked
    //         $table->text('file_link'); // nvarchar(1000) Checked (Text type handles long URLs gracefully)
    //         $table->string('from_email', 100)->nullable(); // nvarchar(100) Checked
    //         $table->string('to_email', 100)->nullable(); // nvarchar(100) Checked
    //         $table->string('file_info', 500)->nullable(); // nvarchar(100) Checked
    //         $table->string('description', 1500)->nullable(); // nvarchar(100) Checked
    //         $table->string('status',50)->nullable(); // nvarchar(100) Checked
    //          $table->dateTime('is_sent')->useCurrent(); // nvarchar(100) Checked
    //            $table->dateTime('is_opened')->nullable(); // nvarchar(100) Checked
    //         $table->timestamps(); // Automatically creates nullable created_at and updated_at datetime fields
    //     });
    // }

    public function up(): void
{
    Schema::create('ao_file_links', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('item_id')->nullable();
        $table->string('item_code', 100)->nullable();
        $table->string('mo', 100)->nullable();
        $table->string('ao_name', 50)->nullable();
        $table->string('ao_user_id', 100)->nullable();
        $table->text('file_link');
        $table->string('from_email', 100)->nullable();
        $table->string('to_email', 100)->nullable();
        $table->string('file_info', 500)->nullable();
        $table->string('description', 1500)->nullable();
        $table->dateTime('is_sent')->useCurrent();
        $table->dateTime('is_opened')->nullable();
        $table->timestamps(); // created_at and updated_at
        $table->string('status', 50)->nullable();

        // Workflow & Revision Flags
        $table->boolean('approved')->default(false)->nullable();
        $table->integer('revision')->default(0)->nullable();
        $table->boolean('retouching')->default(false)->nullable();
        $table->boolean('re_assigned')->default(false)->nullable();
        $table->boolean('is_running')->default(false)->nullable();

        // Specifications & Dimensions
        $table->string('spread_size', 100)->nullable();
        $table->string('folded_size', 100)->nullable();
        $table->string('colors', 255)->nullable();
        $table->integer('num_of_colors')->nullable();
        $table->string('image_type', 100)->nullable();
        $table->string('client_name', 255)->nullable();
        $table->string('spread_h', 8, 2)->nullable();
        $table->string('spread_w', 8, 2)->nullable();
        $table->string('spread_l', 8, 2)->nullable();
        $table->string('folded_h', 8, 2)->nullable();
        $table->string('folded_w', 8, 2)->nullable();
        $table->string('folded_l', 8, 2)->nullable();

        // Audit & Assignments
        $table->string('created_by', 100)->nullable();
        $table->string('updated_by', 100)->nullable();
        $table->string('assigned_to_gd_supervisor', 100)->nullable();
        $table->unsignedBigInteger('assigned_to_role_id')->nullable();

        // References & Additional Specs

        $table->string('with_lsd', 500)->nullable();
        $table->string('rfa_reference', 100)->nullable();
        $table->string('application', 255)->nullable();
        $table->string('file_source', 255)->nullable();
        $table->string('file_source_other', 255)->nullable();
        $table->text('other_specs1')->nullable();
        $table->text('other_specs2')->nullable();
        $table->text('other_specs3')->nullable();
        $table->text('text_specs')->nullable();
        $table->text('text_specs')->nullable();
        $table->text('action_taken')->nullable();
        $table->text('gd_assess')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
