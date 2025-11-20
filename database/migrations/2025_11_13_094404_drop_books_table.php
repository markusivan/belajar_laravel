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
        // Menghapus tabel 'books' jika ada
        Schema::dropIfExists('books');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kosongkan fungsi down jika tabel memang dihapus permanen
    }
};
