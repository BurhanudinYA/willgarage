<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
    ];

    protected $hidden = [
        'password',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'user_id', 'user_id');
    }

    public function advisorAppointments()
    {
        return $this->hasMany(ServiceAppointment::class, 'service_advisor_id', 'user_id');
    }

    public function mechanicAppointments()
    {
        return $this->hasMany(ServiceAppointment::class, 'mechanic_id', 'user_id');
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class, 'user_id', 'user_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'cashier_id', 'user_id');
    }
}