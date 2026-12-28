<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
<<<<<<< HEAD
    use Notifiable;
=======
    use HasFactory, Notifiable;
>>>>>>> fitur/user-staff-jadwal-service

    public const ROLE_ADMIN = 'admin';
    public const ROLE_SERVICE_ADVISOR = 'service_advisor';
    public const ROLE_MECHANIC = 'mechanic';
    public const ROLE_CUSTOMER = 'customer';

    protected $table = 'users';

    protected $primaryKey = 'user_id';

<<<<<<< HEAD
=======
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SERVICE_ADVISOR = 'service_advisor';
    public const ROLE_MECHANIC = 'mechanic';
    public const ROLE_CUSTOMER = 'customer';

>>>>>>> fitur/user-staff-jadwal-service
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

<<<<<<< HEAD
    protected function casts(): array {
=======
    protected function casts(): array
    {
>>>>>>> fitur/user-staff-jadwal-service
        return [
            'password' => 'hashed',
        ];
    }

<<<<<<< HEAD
    public function hasRole(string ...$roles): bool {
        return in_array($this->role, $roles, true);
    }

    public function vehicles() {
        return $this->hasMany(Vehicle::class, 'user_id', 'user_id');
    }

    public function advisorAppointments()
    {
        return $this->hasMany(ServiceAppointment::class, 'service_advisor_id', 'user_id');
    }

=======
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'user_id', 'user_id');
    }

>>>>>>> fitur/user-staff-jadwal-service
    public function mechanicAppointments()
    {
        return $this->hasMany(ServiceAppointment::class, 'mechanic_id', 'user_id');
    }
<<<<<<< HEAD

    public function stockLogs() {
        return $this->hasMany(StockLog::class, 'user_id', 'user_id');
    }

    public function transactions() {
        return $this->hasMany(Transaction::class, 'cashier_id', 'user_id');
    }
}
=======
}
>>>>>>> fitur/user-staff-jadwal-service
