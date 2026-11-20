<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLog extends Model {
    protected $primaryKey = 'stock_log_id';
    const UPDATED_AT = null;

    protected $fillable = [
        'sparepart_id',
        'user_id',
        'type',
        'quantity',
        'description',
    ];

    public function sparepart() {
        return $this->belongsTo(Sparepart::class, 'sparepart_id', 'sparepart_id');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
