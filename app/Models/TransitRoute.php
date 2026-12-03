<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransitRoute extends Model
{
    use HasFactory;

    protected $table = 'transit_routes';

    protected $fillable = [
        'route_code',
        'origin',
        'destination',
        'distance_km',
        'base_fare',
        'status',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
