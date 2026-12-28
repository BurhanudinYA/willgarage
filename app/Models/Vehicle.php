<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $primaryKey = 'vehicle_id';
    protected $fillable = ['user_id', 'license_plate', 'vehicle_type', 'brand_and_model', 'year'];

<<<<<<< HEAD
    protected $fillable = [
        'user_id',
        'license_plate',
        'vehicle_type',
        'brand_and_model',
        'year',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

=======
>>>>>>> fitur/user-staff-jadwal-service
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
<<<<<<< HEAD

    public function appointments()
    {
        return $this->hasMany(ServiceAppointment::class, 'vehicle_id', 'vehicle_id');
    }
=======
>>>>>>> fitur/user-staff-jadwal-service
}