<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceDetail extends Model {
    protected $primaryKey = 'service_detail_id';
    public $timestamps = false;

    protected $fillable = [
        'appointment_id',
        'service_id',
        'sparepart_id',
        'quantity',
        'subtotal',
    ];

    public function appointment() {
        return $this->belongsTo(ServiceAppointment::class, 'appointment_id', 'appointment_id');
    }

    public function service() {
        return $this->belongsTo(Service::class, 'service_id', 'service_id');
    }

    public function sparepart() {
        return $this->belongsTo(Sparepart::class, 'sparepart_id', 'sparepart_id');
    }
}
