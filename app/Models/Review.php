<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_id',
        'booking_id',
        'rating',
        'comment',
        'cleanliness_rating',
        'communication_rating',
        'check_in_rating',
        'accuracy_rating',
        'location_rating',
        'value_rating',
        'is_approved',
        'approved_at',
        'approved_by'
    ];

    protected $casts = [
        'rating' => 'integer',
        'cleanliness_rating' => 'integer',
        'communication_rating' => 'integer',
        'check_in_rating' => 'integer',
        'accuracy_rating' => 'integer',
        'location_rating' => 'integer',
        'value_rating' => 'integer',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime'
    ];

    protected $dates = [
        'approved_at',
        'created_at',
        'updated_at'
    ];

    /**
     * Get the user that wrote the review
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the property that was reviewed
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Get the booking associated with this review
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the user who approved this review
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope a query to only include approved reviews
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope a query to only include pending reviews
     */
    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    /**
     * Scope a query to order by rating (highest first)
     */
    public function scopeHighestRated($query)
    {
        return $query->orderBy('rating', 'desc');
    }

    /**
     * Scope a query to order by rating (lowest first)
     */
    public function scopeLowestRated($query)
    {
        return $query->orderBy('rating', 'asc');
    }

    /**
     * Scope a query to filter by minimum rating
     */
    public function scopeMinRating($query, $rating)
    {
        return $query->where('rating', '>=', $rating);
    }

    /**
     * Get the average of all detailed ratings
     */
    public function getDetailedAverageAttribute()
    {
        $ratings = [
            $this->cleanliness_rating,
            $this->communication_rating,
            $this->check_in_rating,
            $this->accuracy_rating,
            $this->location_rating,
            $this->value_rating
        ];

        $validRatings = array_filter($ratings, function($rating) {
            return $rating !== null && $rating > 0;
        });

        if (empty($validRatings)) {
            return $this->rating;
        }

        return round(array_sum($validRatings) / count($validRatings), 1);
    }

    /**
     * Get star display for rating
     */
    public function getStarsAttribute()
    {
        $fullStars = floor($this->rating);
        $halfStar = ($this->rating - $fullStars) >= 0.5 ? 1 : 0;
        $emptyStars = 5 - $fullStars - $halfStar;

        return [
            'full' => $fullStars,
            'half' => $halfStar,
            'empty' => $emptyStars
        ];
    }

    /**
     * Get formatted creation date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M j, Y');
    }

    /**
     * Get time ago format
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Check if review is recent (within 30 days)
     */
    public function isRecent()
    {
        return $this->created_at->diffInDays(now()) <= 30;
    }

    /**
     * Approve the review
     */
    public function approve($approvedBy = null)
    {
        $this->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => $approvedBy
        ]);

        return $this;
    }

    /**
     * Reject/unapprove the review
     */
    public function reject()
    {
        $this->update([
            'is_approved' => false,
            'approved_at' => null,
            'approved_by' => null
        ]);

        return $this;
    }

    /**
     * Get review sentiment (positive, neutral, negative)
     */
    public function getSentimentAttribute()
    {
        if ($this->rating >= 4) {
            return 'positive';
        } elseif ($this->rating >= 3) {
            return 'neutral';
        } else {
            return 'negative';
        }
    }

    /**
     * Get review sentiment color
     */
    public function getSentimentColorAttribute()
    {
        switch ($this->sentiment) {
            case 'positive':
                return 'green';
            case 'neutral':
                return 'yellow';
            case 'negative':
                return 'red';
            default:
                return 'gray';
        }
    }

    /**
     * Get truncated comment for previews
     */
    public function getTruncatedCommentAttribute($length = 150)
    {
        if (strlen($this->comment) <= $length) {
            return $this->comment;
        }

        return substr($this->comment, 0, $length) . '...';
    }

    /**
     * Check if user can edit this review
     */
    public function canBeEditedBy($userId)
    {
        // Users can edit their own reviews within 24 hours
        return $this->user_id === $userId && 
               $this->created_at->diffInHours(now()) <= 24;
    }

    /**
     * Get all detailed ratings as array
     */
    public function getDetailedRatingsAttribute()
    {
        return [
            'cleanliness' => $this->cleanliness_rating,
            'communication' => $this->communication_rating,
            'check_in' => $this->check_in_rating,
            'accuracy' => $this->accuracy_rating,
            'location' => $this->location_rating,
            'value' => $this->value_rating
        ];
    }

    /**
     * Calculate average rating for a property
     */
    public static function getAverageRatingForProperty($propertyId)
    {
        return static::where('property_id', $propertyId)
                    ->approved()
                    ->avg('rating') ?? 0;
    }

    /**
     * Get rating distribution for a property
     */
    public static function getRatingDistributionForProperty($propertyId)
    {
        $distribution = [];
        
        for ($i = 1; $i <= 5; $i++) {
            $count = static::where('property_id', $propertyId)
                          ->approved()
                          ->where('rating', $i)
                          ->count();
            $distribution[$i] = $count;
        }

        return $distribution;
    }

    /**
     * Get recent reviews for a property
     */
    public static function getRecentForProperty($propertyId, $limit = 5)
    {
        return static::where('property_id', $propertyId)
                    ->approved()
                    ->with('user')
                    ->latest()
                    ->limit($limit)
                    ->get();
    }

    /**
     * Get top-rated reviews for a property
     */
    public static function getTopRatedForProperty($propertyId, $limit = 5)
    {
        return static::where('property_id', $propertyId)
                    ->approved()
                    ->with('user')
                    ->where('rating', '>=', 4)
                    ->latest()
                    ->limit($limit)
                    ->get();
    }

    /**
     * Search reviews by comment content
     */
    public static function searchByComment($searchTerm)
    {
        return static::approved()
                    ->where('comment', 'like', '%' . $searchTerm . '%')
                    ->with(['user', 'property'])
                    ->latest();
    }

    /**
     * Get reviews that mention specific keywords
     */
    public static function mentioning($keywords)
    {
        $query = static::approved();

        foreach ($keywords as $keyword) {
            $query->where('comment', 'like', '%' . $keyword . '%');
        }

        return $query->with(['user', 'property'])->latest();
    }

    /**
     * Get monthly review statistics
     */
    public static function getMonthlyStats($year = null)
    {
        $year = $year ?? now()->year;
        
        $stats = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $count = static::whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->approved()
                          ->count();
            
            $avgRating = static::whereYear('created_at', $year)
                              ->whereMonth('created_at', $month)
                              ->approved()
                              ->avg('rating');
            
            $stats[$month] = [
                'count' => $count,
                'average_rating' => round($avgRating ?? 0, 1)
            ];
        }

        return $stats;
    }
}
