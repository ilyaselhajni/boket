<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_id',
        'check_in',
        'check_out',
        'guests',
        'nights',
        'total_price',
        'status',
        'payment_status',
        'stripe_session_id',
        'stripe_payment_intent_id',
        'special_requests',
        'guest_name',
        'guest_email',
        'guest_phone',
        'cancellation_reason',
        'cancelled_at',
        'confirmed_at',
        'check_in_at',
        'check_out_at',
        'duration_minutes'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'total_price' => 'decimal:2',
        'guests' => 'integer',
        'nights' => 'integer',
        'duration_minutes' => 'integer',
        'cancelled_at' => 'datetime',
        'confirmed_at' => 'datetime'
    ];

    protected $dates = [
        'check_in',
        'check_out',
        'check_in_at',
        'check_out_at',
        'cancelled_at',
        'confirmed_at',
        'created_at',
        'updated_at'
    ];

    // Booking statuses
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REFUNDED = 'refunded';

    // Payment statuses
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_FAILED = 'failed';
    const PAYMENT_REFUNDED = 'refunded';

    /**
     * Get the user that owns the booking
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the property that was booked
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Get the payments for this booking
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the review for this booking
     */
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Scope a query to only include confirmed bookings
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    /**
     * Scope a query to only include pending bookings
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope a query to only include cancelled bookings
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope a query to only include completed bookings
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope a query to only include paid bookings
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', self::PAYMENT_PAID);
    }

    /**
     * Scope a query for upcoming bookings
     */
    public function scopeUpcoming($query)
    {
        return $query->where('check_in', '>', now())
                    ->whereIn('status', [self::STATUS_CONFIRMED, self::STATUS_PENDING]);
    }

    /**
     * Scope a query for current bookings (guest is currently staying)
     */
    public function scopeCurrent($query)
    {
        return $query->where('check_in', '<=', now())
                    ->where('check_out', '>', now())
                    ->where('status', self::STATUS_CONFIRMED);
    }

    /**
     * Scope a query for past bookings
     */
    public function scopePast($query)
    {
        return $query->where('check_out', '<', now());
    }

    /**
     * Check if booking is cancellable
     */
    public function isCancellable()
    {
        if ($this->status !== self::STATUS_CONFIRMED) {
            return false;
        }

        // Can't cancel if check-in is today or has passed
        if ($this->check_in <= now()->toDateString()) {
            return false;
        }

        return true;
    }

    /**
     * Check if booking is refundable
     */
    public function isRefundable()
    {
        if (!$this->isCancellable()) {
            return false;
        }

        // Check cancellation policy
        $property = $this->property;
        $daysUntilCheckIn = now()->diffInDays($this->check_in);

        switch ($property->cancellation_policy ?? 'moderate') {
            case 'flexible':
                return $daysUntilCheckIn >= 1;
            case 'moderate':
                return $daysUntilCheckIn >= 5;
            case 'strict':
                return $daysUntilCheckIn >= 14;
            default:
                return $daysUntilCheckIn >= 5;
        }
    }

    /**
     * Calculate refund amount based on cancellation policy
     */
    public function getRefundAmount()
    {
        if (!$this->isRefundable()) {
            return 0;
        }

        $property = $this->property;
        $daysUntilCheckIn = now()->diffInDays($this->check_in);

        switch ($property->cancellation_policy ?? 'moderate') {
            case 'flexible':
                return $daysUntilCheckIn >= 1 ? $this->total_price : 0;
            
            case 'moderate':
                if ($daysUntilCheckIn >= 5) {
                    return $this->total_price;
                } elseif ($daysUntilCheckIn >= 1) {
                    return $this->total_price * 0.5; // 50% refund
                }
                return 0;
            
            case 'strict':
                if ($daysUntilCheckIn >= 14) {
                    return $this->total_price;
                } elseif ($daysUntilCheckIn >= 7) {
                    return $this->total_price * 0.5; // 50% refund
                }
                return 0;
            
            default:
                return $daysUntilCheckIn >= 5 ? $this->total_price : 0;
        }
    }

    /**
     * Cancel the booking
     */
    public function cancel($reason = null)
    {
        $this->update([
            'status' => self::STATUS_CANCELLED,
            'cancellation_reason' => $reason,
            'cancelled_at' => now()
        ]);

        return $this;
    }

    /**
     * Confirm the booking
     */
    public function confirm()
    {
        $this->update([
            'status' => self::STATUS_CONFIRMED,
            'confirmed_at' => now()
        ]);

        return $this;
    }

    /**
     * Mark booking as completed
     */
    public function complete()
    {
        $this->update([
            'status' => self::STATUS_COMPLETED
        ]);

        return $this;
    }

    /**
     * Get booking duration in nights
     */
    public function getDurationAttribute()
    {
        return $this->check_in->diffInDays($this->check_out);
    }

    /**
     * Get formatted check-in date
     */
    public function getFormattedCheckInAttribute()
    {
        return $this->check_in->format('M j, Y');
    }

    /**
     * Get formatted check-out date
     */
    public function getFormattedCheckOutAttribute()
    {
        return $this->check_out->format('M j, Y');
    }

    /**
     * Get booking status badge color
     */
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case self::STATUS_CONFIRMED:
                return 'green';
            case self::STATUS_PENDING:
                return 'yellow';
            case self::STATUS_CANCELLED:
                return 'red';
            case self::STATUS_COMPLETED:
                return 'blue';
            case self::STATUS_REFUNDED:
                return 'purple';
            default:
                return 'gray';
        }
    }

    /**
     * Get payment status badge color
     */
    public function getPaymentStatusColorAttribute()
    {
        switch ($this->payment_status) {
            case self::PAYMENT_PAID:
                return 'green';
            case self::PAYMENT_PENDING:
                return 'yellow';
            case self::PAYMENT_FAILED:
                return 'red';
            case self::PAYMENT_REFUNDED:
                return 'purple';
            default:
                return 'gray';
        }
    }

    /**
     * Check if booking can be reviewed
     */
    public function canBeReviewed()
    {
        return $this->status === self::STATUS_COMPLETED && 
               $this->check_out < now() && 
               !$this->review;
    }

    /**
     * Get days until check-in
     */
    public function getDaysUntilCheckInAttribute()
    {
        if ($this->check_in <= now()) {
            return 0;
        }

        return now()->diffInDays($this->check_in);
    }

    /**
     * Check if booking is currently active (guest is staying)
     */
    public function isActive()
    {
        return $this->check_in <= now() && 
               $this->check_out > now() && 
               $this->status === self::STATUS_CONFIRMED;
    }

    /**
     * Check if booking is upcoming
     */
    public function isUpcoming()
    {
        return $this->check_in > now() && 
               in_array($this->status, [self::STATUS_CONFIRMED, self::STATUS_PENDING]);
    }

    /**
     * Check if booking is past
     */
    public function isPast()
    {
        return $this->check_out < now();
    }

    /**
     * Auto-complete bookings that have passed check-out date
     */
    public static function autoCompleteBookings()
    {
        static::where('status', self::STATUS_CONFIRMED)
              ->where('check_out', '<', now())
              ->update(['status' => self::STATUS_COMPLETED]);
    }

    /**
     * Get total revenue for a date range
     */
    public static function getRevenue($startDate = null, $endDate = null)
    {
        $query = static::where('payment_status', self::PAYMENT_PAID);

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query->sum('total_price');
    }
}
