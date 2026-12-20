// database/migrations/xxxx_xx_xx_000008_create_pembayarans_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('pembayaran_id');
            $table->foreignId('booking_id')->constrained('bookings', 'booking_id')->cascadeOnDelete();
            $table->string('jenis_pembayaran');
            $table->string('metode');
            $table->decimal('jumlah_bayar', 12, 2)->default(0);
            $table->dateTime('tanggal_bayar')->nullable();
            $table->string('bukti_transfer')->nullable();
            $table->string('status_verifikasi')->default('menunggu');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};