// database/migrations/xxxx_xx_xx_000005_create_produks_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id('produk_id');
            $table->string('nama_produk');
            $table->foreignId('kategori_id')->constrained('kategori_produks', 'kategori_id')->cascadeOnDelete();
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_sewa', 12, 2)->default(0);
            $table->unsignedInteger('stok')->default(1);
            $table->string('foto')->nullable();
            $table->string('status_produk')->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};