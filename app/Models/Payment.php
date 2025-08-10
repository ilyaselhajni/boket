<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'amount',
        'currency',
        'status',
        'payment_method',
        'type',
        'stripe_payment_intent_id',
        'stripe_session_id',
        'stripe_refund_id',
        'transaction_id',
        'gateway_response',
        'failure_reason',
        'processed_at',
        'refunded_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'gateway_response' => 'array',
        'processed_at' => 'datetime',
        'refunded_at' => 'datetime'
    ];

    protected $dates = [
        'processed_at',
        'refunded_at',
        'created_at',
        'updated_at'
    ];

    // Payment statuses
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REFUNDED = 'refunded';

    // Payment types
    const TYPE_PAYMENT = 'payment';
    const TYPE_REFUND = 'refund';
    const TYPE_PARTIAL_REFUND = 'partial_refund';

    // Payment methods
    const METHOD_STRIPE = 'stripe';
    const METHOD_PAYPAL = 'paypal';
    const METHOD_BANK_TRANSFER = 'bank_transfer';
    const METHOD_CASH = 'cash';

    /**
     * Get the booking that owns the payment
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the user that made the payment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include completed payments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope a query to only include pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope a query to only include failed payments
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    /**
     * Scope a query to only include refunded payments
     */
    public function scopeRefunded($query)
    {
        return $query->where('status', self::STATUS_REFUNDED);
    }

    /**
     * Scope a query to only include payments (not refunds)
     */
    public function scopePayments($query)
    {
        return $query->where('type', self::TYPE_PAYMENT);
    }

    /**
     * Scope a query to only include refunds
     */
    public function scopeRefunds($query)
    {
        return $query->whereIn('type', [self::TYPE_REFUND, self::TYPE_PARTIAL_REFUND]);
    }

    /**
     * Scope a query by payment method
     */
    public function scopeByMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope a query for a date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute()
    {
        $symbol = $this->getCurrencySymbol();
        return $symbol . number_format(abs($this->amount), 2);
    }

    /**
     * Get currency symbol
     */
    public function getCurrencySymbol()
    {
        $symbols = [
            'usd' => '$',
            'eur' => '€',
            'gbp' => '£',
            'jpy' => '¥',
            'cad' => 'C$',
            'aud' => 'A$',
        ];

        return $symbols[strtolower($this->currency)] ?? strtoupper($this->currency);
    }

    /**
     * Get payment status color for UI
     */
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case self::STATUS_COMPLETED:
                return 'green';
            case self::STATUS_PENDING:
            case self::STATUS_PROCESSING:
                return 'yellow';
            case self::STATUS_FAILED:
            case self::STATUS_CANCELLED:
                return 'red';
            case self::STATUS_REFUNDED:
                return 'purple';
            default:
                return 'gray';
        }
    }

    /**
     * Get payment type color for UI
     */
    public function getTypeColorAttribute()
    {
        switch ($this->type) {
            case self::TYPE_PAYMENT:
                return 'green';
            case self::TYPE_REFUND:
            case self::TYPE_PARTIAL_REFUND:
                return 'red';
            default:
                return 'gray';
        }
    }

    /**
     * Check if payment is successful
     */
    public function isSuccessful()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if payment is pending
     */
    public function isPending()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_PROCESSING]);
    }

    /**
     * Check if payment failed
     */
    public function isFailed()
    {
        return in_array($this->status, [self::STATUS_FAILED, self::STATUS_CANCELLED]);
    }

    /**
     * Check if payment is refunded
     */
    public function isRefunded()
    {
        return $this->status === self::STATUS_REFUNDED;
    }

    /**
     * Check if this is a refund
     */
    public function isRefund()
    {
        return in_array($this->type, [self::TYPE_REFUND, self::TYPE_PARTIAL_REFUND]);
    }

    /**
     * Mark payment as completed
     */
    public function markAsCompleted($transactionId = null)
    {
        $this->update([
            'status' => self::STATUS_COMPLETED,
            'transaction_id' => $transactionId,
            'processed_at' => now()
        ]);

        return $this;
    }

    /**
     * Mark payment as failed
     */
    public function markAsFailed($reason = null)
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'failure_reason' => $reason
        ]);

        return $this;
    }

    /**
     * Mark payment as refunded
     */
    public function markAsRefunded($refundId = null)
    {
        $this->update([
            'status' => self::STATUS_REFUNDED,
            'stripe_refund_id' => $refundId,
            'refunded_at' => now()
        ]);

        return $this;
    }

    /**
     * Get formatted creation date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M j, Y g:i A');
    }

    /**
     * Get time ago format
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get payment method display name
     */
    public function getMethodDisplayNameAttribute()
    {
        $names = [
            self::METHOD_STRIPE => 'Credit Card (Stripe)',
            self::METHOD_PAYPAL => 'PayPal',
            self::METHOD_BANK_TRANSFER => 'Bank Transfer',
            self::METHOD_CASH => 'Cash'
        ];

        return $names[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    /**
     * Get net amount (positive for payments, negative for refunds)
     */
    public function getNetAmountAttribute()
    {
        return $this->isRefund() ? -abs($this->amount) : abs($this->amount);
    }

    /**
     * Calculate total revenue for a date range
     */
    public static function getTotalRevenue($startDate = null, $endDate = null)
    {
        $query = static::completed()->payments();

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query->sum('amount');
    }

    /**
     * Calculate total refunds for a date range
     */
    public static function getTotalRefunds($startDate = null, $endDate = null)
    {
        $query = static::completed()->refunds();

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query->sum('amount');
    }

    /**
     * Get payment statistics for dashboard
     */
    public static function getStats($startDate = null, $endDate = null)
    {
        $baseQuery = static::query();

        if ($startDate) {
            $baseQuery->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $baseQuery->where('created_at', '<=', $endDate);
        }

        return [
            'total_payments' => (clone $baseQuery)->payments()->completed()->count(),
            'total_revenue' => (clone $baseQuery)->payments()->completed()->sum('amount'),
            'total_refunds' => (clone $baseQuery)->refunds()->completed()->sum('amount'),
            'pending_payments' => (clone $baseQuery)->payments()->pending()->count(),
            'failed_payments' => (clone $baseQuery)->payments()->failed()->count(),
            'average_payment' => (clone $baseQuery)->payments()->completed()->avg('amount') ?? 0,
        ];
    }

    /**
     * Get monthly payment statistics
     */
    public static function getMonthlyStats($year = null)
    {
        $year = $year ?? now()->year;
        $stats = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyPayments = static::payments()
                                   ->completed()
                                   ->whereYear('created_at', $year)
                                   ->whereMonth('created_at', $month);

            $monthlyRefunds = static::refunds()
                                  ->completed()
                                  ->whereYear('created_at', $year)
                                  ->whereMonth('created_at', $month);

            $stats[$month] = [
                'revenue' => $monthlyPayments->sum('amount'),
                'refunds' => $monthlyRefunds->sum('amount'),
                'net_revenue' => $monthlyPayments->sum('amount') - $monthlyRefunds->sum('amount'),
                'payment_count' => $monthlyPayments->count(),
                'refund_count' => $monthlyRefunds->count(),
            ];
        }

        return $stats;
    }

    /**
     * Get payment method distribution
     */
    public static function getMethodDistribution($startDate = null, $endDate = null)
    {
        $query = static::completed()->payments();

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                    ->groupBy('payment_method')
                    ->get()
                    ->keyBy('payment_method');
    }
}
