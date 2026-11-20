<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('transaction_id');
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('appointment_id')->constrained('service_appointments', 'appointment_id')->cascadeOnDelete();
            $table->foreignId('cashier_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->decimal('total_amount', 12, 2);
            $table->decimal('tax', 12, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2);
            $table->enum('payment_method', ['Cash', 'Transfer', 'QRIS']);
            $table->enum('payment_status', ['Lunas', 'Belum Lunas'])->default('Belum Lunas');
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transactions');
    }
};
