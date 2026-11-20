<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model {
    protected $primaryKey = 'sparepart_id';

    protected $fillable = [
        'part_code',
        'part_name',
        'stock',
        'purchase_price',
        'selling_price',
    ];

    public function serviceDetails() {
        return $this->hasMany(ServiceDetail::class, 'sparepart_id', 'sparepart_id');
    }

    public function stockLogs() {
        return $this->hasMany(StockLog::class, 'sparepart_id', 'sparepart_id');
    }
}
