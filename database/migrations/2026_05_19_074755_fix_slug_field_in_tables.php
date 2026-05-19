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
        // Для posts
        Schema::table('posts', function (Blueprint $table) {
            $table->string('slug')->nullable()->change();
        });
        
        // Для categories
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->change();
        });
        
        // Для tags
        Schema::table('tags', function (Blueprint $table) {
            $table->string('slug')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
