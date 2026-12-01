<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceDetail extends Model
{
    protected $primaryKey = 'service_details_id';
    public $timestamps = false;
    protected $fillable = ['appointment_id', 'service_id', 'sparepart_id', 'quantity', 'subtotal'];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'service_id');
    }
}