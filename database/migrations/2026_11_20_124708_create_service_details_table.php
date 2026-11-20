<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('service_details', function (Blueprint $table){
            $table->id('service_details_id');
            $table->foreignId('appointment_id')->constrained('service_appointments', 'appointment_id')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services', 'service_id')->nullOnDelete();
            $table->foreignId('sparepart_id')->nullable()->constrained('spareparts', 'sparepart_id')->nullOnDelete();
            $table->integer('quantity')->default(1);
            $table->decimal('subtotal', 12, 2);
        });
    }

    public function down(): void {
        Schema::dropIfExists('service_details');
    }
};
