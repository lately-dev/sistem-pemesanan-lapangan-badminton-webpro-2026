<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Relasi pelanggan dan lapangan
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('court_id')
                ->constrained('courts')
                ->restrictOnDelete();

            // Informasi jadwal pemesanan
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');

            // Informasi biaya
            $table->unsignedTinyInteger('racket_quantity')->default(0);
            $table->decimal('court_price', 12, 2);
            $table->decimal('racket_price', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);

            // Status pemesanan
            $table->enum('status', [
                'pending_payment',
                'pending_verification',
                'confirmed',
                'expired',
                'cancelled'
            ])->default('pending_payment');

            // Batas waktu pembayaran
            $table->timestamp('payment_deadline')->nullable();

            $table->timestamps();

            // Index untuk pencarian jadwal
            $table->index(['court_id', 'booking_date']);
            $table->index(['customer_id', 'booking_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
