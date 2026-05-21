<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GymClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'title', 'description', 'category_id',
        'instructor', 'schedule_at', 'capacity'
    ];

    protected $casts = [
        'schedule_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'class_id');
    }

    public function confirmedBookingsCount(): int
    {
        return $this->bookings()->where('status', 'confirmed')->count();
    }

    public function hasAvailableSpots(): bool
    {
        return $this->confirmedBookingsCount() < $this->capacity;
    }
}