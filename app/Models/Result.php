<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'score',
        'passed',
    ];

    protected $casts = [
        'passed' => 'boolean',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    
    protected static function booted()
    {
        static::saving(function ($result) {
            $booking = $result->booking;
            $exam = $booking->exam;
            $result->passed = $result->score >= $exam->pass_score;
        });
    }
}