<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model {
    protected $primaryKey = 'service_id';

    protected $fillable = [
        'service_name',
        'category',
        'price',
        'description',
    ];

    public function serviceDetails() {
        return $this->hasMany(ServiceDetail::class, 'service_id', 'service_id');
    }
}
