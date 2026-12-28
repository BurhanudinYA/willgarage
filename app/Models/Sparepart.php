<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sparepart extends Model
{
    public const LOW_STOCK_THRESHOLD = 5;

    public const CATEGORIES = [
        'OIL' => 'Oli & Pelumas',
        'FLT' => 'Filter (Oli / Udara / AC)',
        'BRK' => 'Brake System',
        'SUS' => 'Suspension & Kaki-Kaki',
        'TYR' => 'Ban & Velg',
        'ENG' => 'Mesin & Komponen',
        'IGN' => 'Pengapian & Busi',
        'ELC' => 'Kelistrikan & Aki',
        'CLT' => 'Pendingin & Radiator',
        'TRN' => 'Transmisi & Kopling',
        'EXH' => 'Knalpot & Exhaust',
        'BDY' => 'Body & Eksterior',
        'INT' => 'Interior & AC',
        'CHM' => 'Chemical & Car Care',
        'ACC' => 'Aksesoris',
    ];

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

    public function serviceDetails(): HasMany
    {
        return $this->hasMany(ServiceDetail::class, 'sparepart_id', 'sparepart_id');
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class, 'sparepart_id', 'sparepart_id');
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= self::LOW_STOCK_THRESHOLD;
    }

    public function getCategoryLabelAttribute(): string
    {
        $parts = explode('-', strtoupper((string) $this->part_code));
        $prefix = ($parts[0] === 'SP' && isset($parts[1])) ? $parts[1] : ($parts[0] ?? '');

        if ($prefix === 'BBK') {
            $prefix = 'BRK';
        }

        return self::CATEGORIES[$prefix] ?? 'Umum';
    }
}
