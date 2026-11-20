<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('stock_logs', function (Blueprint $table) {
        $table->id('stock_log_id');
        $table->foreignId('sparepart_id')->constrained('spareparts', 'sparepart_id')->cascadeOnDelete();
        $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
        $table->enum('type', ['in', 'out']);
        $table->integer('quantity');
        $table->string('description', 255)->nullable();
        $table->timestamp('created_at')->nullable()->useCurrent();
    });
    }

    public function down(): void {
        Schema::dropIfExists('stock_logs');
    }
};
