// database/migrations/xxxx_xx_xx_000003_create_konten_profils_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('konten_profils', function (Blueprint $table) {
            $table->id('konten_id');
            $table->string('judul');
            $table->string('jenis_konten');
            $table->longText('isi')->nullable();
            $table->string('file_media')->nullable();
            $table->foreignId('diperbarui_oleh')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_profils');
    }
};