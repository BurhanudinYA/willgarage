<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('service_appointments', function (Blueprint $table){
            $table->id('appointment_id');
            $table->foreignId('vehicle_id')->constrained('vehicles', 'vehicle_id')->cascadeOnDelete();
            $table->foreignId('service_advisor_id')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->foreignId('mechanic_id')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->dateTime('booking_date');
            $table->enum('status', ['Menunggu', 'Sedang Dikerjakan', 'Selesai', 'Batal'])->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('service_appointments');
    }
};
