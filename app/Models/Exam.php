<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'name',
        'exam_datetime',
        'description',
        'pass_score',
        'status',
    ];

    protected $casts = [
        'exam_datetime' => 'datetime',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // this helper to check if exam can be booked
    public function isBookable()
    {
        return $this->status === 'active' && $this->exam_datetime > now();
    }

    public function scopeBookable($query)
    {
        return $query->where('status', 'active')
            ->where('exam_datetime', '>', now());
    }
}