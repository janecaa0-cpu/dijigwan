<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Relasi ke buku
            $table->foreignId('book_id')
                  ->constrained('books')
                  ->onDelete('cascade');

            // Peminjam = USER (bukan borrowers)
            $table->foreignId('borrower_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Tanggal pinjam & jatuh tempo
            $table->date('borrow_date');
            $table->date('due_date');

            // Tanggal dikembalikan (nullable)
            $table->date('return_date')->nullable();

            // Status peminjaman
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'returned'
            ])->default('pending');

            // Alasan jika ditolak
            $table->text('reject_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};