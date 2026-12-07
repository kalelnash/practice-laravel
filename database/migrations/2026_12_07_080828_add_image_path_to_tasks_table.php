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
        // Runs when you execute: php artisan migrate
        // Adds the image_path column to the existing tasks table.
        //php artisan migrate
        
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('image_path')->nullable();
        });
    }

    public function down(): void
    {
        // Runs when you execute: php artisan migrate:rollback
        // Removes the image_path column from the tasks table.
        //php artisan migrate:rollback

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }

};
