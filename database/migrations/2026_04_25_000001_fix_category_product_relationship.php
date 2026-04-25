<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel categories yang salah (karena strukturnya terbalik)
        Schema::dropIfExists('categories');

        // Buat ulang tabel categories dengan struktur yang benar
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                      // Primary key auto-increment
            $table->string('name')->unique();  // Nama category harus unik
            $table->timestamps();              // created_at & updated_at
        });

        // Tambahkan category_id ke tabel products
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')   // Foreign key ke categories
                  ->nullable()                  // Boleh null (untuk data lama)
                  ->after('user_id')           // Posisi setelah kolom user_id
                  ->constrained('categories')   // Referensi ke tabel categories
                  ->cascadeOnDelete();          // Hapus product jika category dihapus
        });
    }

    public function down(): void
    {
        // Hapus foreign key dari products
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']); // Hapus constraint FK
            $table->dropColumn('category_id');     // Hapus kolom
        });

        // Hapus tabel categories
        Schema::dropIfExists('categories');
    }
};