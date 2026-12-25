<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLog extends Model {
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';

    protected $table = 'stock_logs';
    protected $primaryKey = 'stock_log_id';

    public $timestamps = false;

    protected $fillable = [
        'sparepart_id',
        'user_id',
        'type',
        'quantity',
        'description',
        'created_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'created_at' => 'datetime',
    ];

    public function sparepart(): BelongsTo {
        return $this->belongsTo(Sparepart::class, 'sparepart_id', 'sparepart_id');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
