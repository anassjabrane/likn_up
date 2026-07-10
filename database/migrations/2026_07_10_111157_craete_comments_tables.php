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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            // Clé étrangère liée à users avec suppression en cascade
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Clé étrangère liée à posts avec suppression en cascade
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->text('content'); // Le corps du commentaire
            $table->timestamps();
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
