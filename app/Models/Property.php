<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'location',
        'price',
        'bedrooms',
        'bathrooms',
        'max_guests',
        'type',
        'main_image',
        'images',
        'amenities',
        'rules',
        'seller_id',
        'is_active',
        'latitude',
        'longitude',
        'address',
        'city',
        'state',
        'country',
        'zip_code',
        'check_in_time',
        'check_out_time',
        'minimum_stay',
        'maximum_stay',
        'cancellation_policy',
        'instant_book',
        'featured',
        'approval_status',
        'rejection_reason',
        'approved_at',
        'approved_by'
    ];

    protected $casts = [
        'images' => 'array',
        'amenities' => 'array',
        'rules' => 'array',
        'is_active' => 'boolean',
        'instant_book' => 'boolean',
        'featured' => 'boolean',
        'price' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'minimum_stay' => 'integer',
        'maximum_stay' => 'integer',
        'approved_at' => 'datetime'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Get the seller that owns the property
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Get the bookings for the property
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the reviews for the property
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the favorites for the property
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Scope a query to only include active properties
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include featured properties
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Scope a query to filter by property type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to filter by location
     */
    public function scopeInLocation($query, $location)
    {
        return $query->where('location', 'like', '%' . $location . '%')
                    ->orWhere('city', 'like', '%' . $location . '%')
                    ->orWhere('state', 'like', '%' . $location . '%')
                    ->orWhere('country', 'like', '%' . $location . '%');
    }

    /**
     * Scope a query to filter by price range
     */
    public function scopePriceBetween($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('price', [$minPrice, $maxPrice]);
    }

    /**
     * Scope a query to filter by guest capacity
     */
    public function scopeForGuests($query, $guests)
    {
        return $query->where('max_guests', '>=', $guests);
    }

    /**
     * Scope a query to filter available properties for given dates
     */
    public function scopeAvailableForDates($query, $checkIn, $checkOut)
    {
        return $query->whereDoesntHave('bookings', function($q) use ($checkIn, $checkOut) {
            $q->where('status', '!=', 'cancelled')
              ->where(function($subQuery) use ($checkIn, $checkOut) {
                  $subQuery->whereBetween('check_in', [$checkIn, $checkOut])
                           ->orWhereBetween('check_out', [$checkIn, $checkOut])
                           ->orWhere(function($dateQuery) use ($checkIn, $checkOut) {
                               $dateQuery->where('check_in', '<=', $checkIn)
                                        ->where('check_out', '>=', $checkOut);
                           });
              });
        });
    }

    /**
     * Get the average rating for the property
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Get the total number of reviews
     */
    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }

    /**
     * Get the main image URL
     */
    public function getMainImageUrlAttribute()
    {
        if ($this->main_image) {
            return $this->main_image;
        }
        
        if ($this->images && count($this->images) > 0) {
            return $this->images[0];
        }
        
        return 'https://via.placeholder.com/800x600?text=No+Image';
    }

    /**
     * Get all image URLs
     */
    public function getImageUrlsAttribute()
    {
        $images = [];
        
        if ($this->main_image) {
            $images[] = $this->main_image;
        }
        
        if ($this->images && is_array($this->images)) {
            $images = array_merge($images, $this->images);
        }
        
        return array_unique($images);
    }

    /**
     * Check if property is available for given dates
     */
    public function isAvailableForDates($checkIn, $checkOut)
    {
        $conflictingBookings = $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($checkIn, $checkOut) {
                $query->whereBetween('check_in', [$checkIn, $checkOut])
                      ->orWhereBetween('check_out', [$checkIn, $checkOut])
                      ->orWhere(function($q) use ($checkIn, $checkOut) {
                          $q->where('check_in', '<=', $checkIn)
                            ->where('check_out', '>=', $checkOut);
                      });
            })
            ->exists();

        return !$conflictingBookings;
    }

    /**
     * Get the property's full address
     */
    public function getFullAddressAttribute()
    {
        $addressParts = array_filter([
            $this->address,
            $this->city,
            $this->state,
            $this->zip_code,
            $this->country
        ]);

        return implode(', ', $addressParts);
    }

    /**
     * Get the property's amenities as a formatted list
     */
    public function getFormattedAmenitiesAttribute()
    {
        if (!$this->amenities || !is_array($this->amenities)) {
            return [];
        }

        return $this->amenities;
    }

    /**
     * Calculate total earnings for this property
     */
    public function getTotalEarningsAttribute()
    {
        return $this->bookings()
                   ->where('status', 'completed')
                   ->where('payment_status', 'paid')
                   ->sum('total_price');
    }

    /**
     * Get the number of completed bookings
     */
    public function getCompletedBookingsCountAttribute()
    {
        return $this->bookings()
                   ->where('status', 'completed')
                   ->count();
    }

    /**
     * Check if property is favorited by a user
     */
    public function isFavoritedBy($userId)
    {
        return $this->favorites()
                   ->where('user_id', $userId)
                   ->exists();
    }

    /**
     * Get similar properties based on type and location
     */
    public function getSimilarProperties($limit = 4)
    {
        return static::where('id', '!=', $this->id)
                    ->where('type', $this->type)
                    ->where('city', $this->city)
                    ->active()
                    ->with(['seller', 'reviews'])
                    ->limit($limit)
                    ->get();
    }

    /**
     * Search properties with various filters
     */
    public static function search($filters = [])
    {
        $query = static::query()->active()->with(['seller', 'reviews']);

        if (!empty($filters['location'])) {
            $query->inLocation($filters['location']);
        }

        if (!empty($filters['check_in']) && !empty($filters['check_out'])) {
            $query->availableForDates($filters['check_in'], $filters['check_out']);
        }

        if (!empty($filters['guests'])) {
            $query->forGuests($filters['guests']);
        }

        if (!empty($filters['type'])) {
            $query->ofType($filters['type']);
        }

        if (!empty($filters['min_price']) && !empty($filters['max_price'])) {
            $query->priceBetween($filters['min_price'], $filters['max_price']);
        }

        if (!empty($filters['amenities'])) {
            foreach ($filters['amenities'] as $amenity) {
                $query->whereJsonContains('amenities', $amenity);
            }
        }

        return $query;
    }

    /**
     * Get the admin who approved this property
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope to get only approved properties
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    /**
     * Scope to get pending properties
     */
    public function scopePending($query)
    {
        return $query->where('approval_status', 'pending');
    }

    /**
     * Check if property is approved
     */
    public function isApproved()
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Check if property is pending approval
     */
    public function isPending()
    {
        return $this->approval_status === 'pending';
    }

    /**
     * Check if property is rejected
     */
    public function isRejected()
    {
        return $this->approval_status === 'rejected';
    }
}
