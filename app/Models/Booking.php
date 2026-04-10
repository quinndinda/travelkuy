<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'flight_id',
        'qty',
        'total_price',
        'status',
        'payment_status',
        'payment_method',
        'payment_date',
        'customer_name',
        'customer_email',
        'customer_phone',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    // Generate unique booking code
    public static function generateBookingCode()
    {
        return 'TRV-' . strtoupper(uniqid());
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Flight
    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    // Accessor status badge
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge bg-warning text-dark">⏳ Pending</span>',
            'paid' => '<span class="badge bg-info">💳 Paid</span>',
            'completed' => '<span class="badge bg-success">✅ Completed</span>',
            'cancelled' => '<span class="badge bg-danger">❌ Cancelled</span>',
        ];
        
        return $badges[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }
}