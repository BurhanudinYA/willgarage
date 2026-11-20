<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('spareparts', function (Blueprint $table) {
            $table->id('sparepart_id');
            $table->string('part_code', 50)->unique();
            $table->string('part_name', 100);
            $table->integer('stock')->default(0);
            $table->decimal('purchase_price', 12, 2);
            $table->decimal('selling_price', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('spareparts');
    }
};
