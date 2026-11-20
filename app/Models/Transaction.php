<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model {
    protected $primaryKey = 'transaction_id';
    const UPDATED_AT = null;

    protected $fillable = [
        'invoice_number',
        'appointment_id',
        'cashier_id',
        'total_amount',
        'tax',
        'grand_total',
        'payment_method',
        'payment_status',
    ];

    public function appointment() {
        return $this->belongsTo(ServiceAppointment::class, 'appointment_id', 'appointment_id');
    }

    public function cashier() {
        return $this->belongsTo(User::class, 'cashier_id', 'user_id');
    }
}
