<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Relasi ke buku
            $table->foreignId('book_id')
                ->constrained()
                ->onDelete('cascade');

            // Relasi ke borrower (karena sistem kamu pakai borrowers)
            $table->foreignId('user_id')
                ->constrained('borrowers')
                ->onDelete('cascade');

            // Rating 1 - 5
            $table->unsignedTinyInteger('rating');

            // Komentar optional
            $table->text('comment')->nullable();

            // Status untuk moderasi admin
            $table->enum('status', ['show', 'hidden'])->default('show');

            $table->timestamps();

            // Supaya 1 user hanya bisa review 1 buku sekali
            $table->unique(['book_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};