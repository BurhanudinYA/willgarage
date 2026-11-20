<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceAppointment extends Model {
    protected $primaryKey = 'appointment_id';

    protected $fillable = [
        'vehicle_id',
        'service_advisor_id',
        'mechanic_id',
        'booking_date',
        'complaint',
        'status',
    ];

    public function vehicle() {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'vehicle_id');
    }

    public function serviceAdvisor() {
        return $this->belongsTo(User::class, 'service_advisor_id', 'user_id');
    }

    public function mechanic() {
        return $this->belongsTo(User::class, 'mechanic_id', 'user_id');
    }

    public function details() {
        return $this->hasMany(ServiceDetail::class, 'appointment_id', 'appointment_id');
    }

    public function transaction() {
        return $this->hasOne(Transaction::class, 'appointment_id', 'appointment_id');
    }
}
