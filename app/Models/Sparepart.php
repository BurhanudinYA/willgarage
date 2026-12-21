<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sparepart extends Model {
    public const LOW_STOCK_THRESHOLD = 5;

    protected $table = 'spareparts';
    protected $primaryKey = 'sparepart_id';

    protected $fillable = [
        'part_code',
        'part_name',
        'stock',
        'purchase_price',
        'selling_price',
    ];

    protected $casts = [
        'stock' => 'integer',
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
    ];

    public function serviceDetails(): HasMany {
        return $this->hasMany(ServiceDetail::class, 'sparepart_id', 'sparepart_id');
    }

    public function stockLogs(): HasMany {
        return $this->hasMany(StockLog::class, 'sparepart_id', 'sparepart_id');
    }

    public function getIsLowStockAttribute(): bool {
        return $this->stock <= self::LOW_STOCK_THRESHOLD;
    }

    public function getCategoryLabelAttribute(): string {
        $prefix = strtoupper(strtok((string) $this->part_code, '-'));

        return match ($prefix) {
            'OIL' => 'Oli & Pelumas',
            'BBK' => 'Brake System',
            'SUS' => 'Suspension',
            'TYR' => 'Ban',
            default => 'Umum',
        };
    }
}
