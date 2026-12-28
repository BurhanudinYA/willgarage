<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceAppointment extends Model
{
    use HasFactory;

    protected $primaryKey = 'appointment_id';

    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DIKERJAKAN = 'Sedang Dikerjakan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_BATAL = 'Batal';

    protected $fillable = [
        'vehicle_id',
        'service_advisor_id',
        'mechanic_id',
        'booking_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'datetime',
        ];
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'vehicle_id');
    }

    public function serviceAdvisor()
    {
        return $this->belongsTo(User::class, 'service_advisor_id', 'user_id');
    }

    public function mechanic()
    {
        return $this->belongsTo(User::class, 'mechanic_id', 'user_id');
    }

    public function serviceDetails()
    {
        return $this->hasMany(ServiceDetail::class, 'appointment_id', 'appointment_id');
    }

    public function details() {
        return $this->serviceDetails();
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'appointment_id', 'appointment_id');
    }
}
