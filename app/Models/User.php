<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    public const ROLE_ADMIN = 'admin';
    public const ROLE_SERVICE_ADVISOR = 'service_advisor';
    public const ROLE_MECHANIC = 'mechanic';
    public const ROLE_CUSTOMER = 'customer';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'user_id', 'user_id');
    }

    public function mechanicAppointments()
    {
        return $this->hasMany(ServiceAppointment::class, 'mechanic_id', 'user_id');
    }
}