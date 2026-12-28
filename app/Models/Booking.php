<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'customer_id',
        'room_id',
        'status',
        'total_amount',
        'down_payment',
        'remaining_amount',
        'notes',
        'expires_at',
        'check_in_at',
        'check_out_at',
        'start_date',
        'end_date',
        'session_type',
        'duration_hours',
        'table_arrangement',
        'number_of_days',
        'booking_details',
    ];

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'total_amount' => 'integer',
            'down_payment' => 'integer',
            'remaining_amount' => 'integer',
            'expires_at' => 'datetime',
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
            'start_date' => 'date',
            'end_date' => 'date',
            'duration_hours' => 'integer',
            'number_of_days' => 'integer',
            'booking_details' => 'array',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class);
    }

    public function hasReview(): bool
    {
        return (bool) $this->review()->exists();
    }

    public function isPendingPayment(): bool
    {
        return $this->status === BookingStatus::PENDING_PAYMENT;
    }

    public function isConfirmed(): bool
    {
        return $this->status === BookingStatus::CONFIRMED;
    }

    public function isExpired(): bool
    {
        return $this->status === BookingStatus::EXPIRED
            || ($this->status === BookingStatus::PENDING_PAYMENT && $this->expires_at?->isPast());
    }

    public function getSpecialNotesAttribute(): string
    {
        $details = $this->booking_details ?? [];
        $notes = $details['special_notes'] ?? $this->notes ?? '';

        if (is_string($notes) && json_validate($notes)) {
            $decoded = json_decode($notes, true);
            return $decoded['special_notes'] ?? $notes;
        }
        return $notes;
    }
}