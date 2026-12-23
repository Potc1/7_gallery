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
        Schema::create('users_pages', function (Blueprint $table) {
            $table->id('custom_page_id');
            $table->foreignId('page_id')->constrained('pages', 'page_id')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('picture_id')->nullable()->constrained('pictures', 'picture_preset_id')->onDelete('set null');
            $table->timestamps();

            // Unique constraint to prevent duplicate user-page-picture combinations
            $table->unique(['user_id', 'page_id', 'picture_id'], 'users_pages_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_pages');
    }
};
