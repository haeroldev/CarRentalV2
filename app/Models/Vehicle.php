<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'make',
        'model',
        'year',
        'registration_number',
        'license_plate',
        'vehicle_type',
        'fuel_type',
        'transmission',
        'seats',
        'price_per_day',
        'description',
        'color',
        'vin',
        'mileage',
        'status',
        'image',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the bookings for this vehicle.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if vehicle is available for rental.
     */
    public function isAvailable()
    {
        return $this->status === 'available';
    }

    /**
     * Get the full vehicle name (make and model).
     */
    public function getFullNameAttribute()
    {
        return "{$this->make} {$this->model} {$this->year}";
    }
}
