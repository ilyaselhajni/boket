<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    /**
     * Display a listing of properties
     */
    public function index(Request $request)
    {
        $query = Property::with(['seller', 'reviews'])
            ->where('is_active', true)
            ->where('approval_status', 'approved');

        // Filter by search term
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Filter by price range
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by number of guests
        if ($request->has('guests') && $request->guests) {
            $query->where('max_guests', '>=', $request->guests);
        }

        // Filter by property type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        $properties = $query->paginate(12);

        return view('properties.index', compact('properties'));
    }

    /**
     * Display the specified property
     */
    public function show($id)
    {
        $property = Property::with(['seller', 'reviews.user', 'bookings'])
                           ->findOrFail($id);

        // Calculate average rating
        $averageRating = $property->reviews->avg('rating') ?? 0;
        $property->average_rating = round($averageRating, 1);
        $property->reviews_count = $property->reviews->count();

        // Check if current user has booked this property
        $hasBooked = false;
        $canReview = false;
        
        if (Auth::check()) {
            $userBooking = $property->bookings()
                                  ->where('user_id', Auth::id())
                                  ->where('status', 'completed')
                                  ->first();
            
            $hasBooked = $userBooking !== null;
            
            // User can review if they have completed booking and haven't reviewed yet
            $existingReview = $property->reviews()
                                     ->where('user_id', Auth::id())
                                     ->first();
            
            $canReview = $hasBooked && !$existingReview;
        }

        return view('properties.show', compact('property', 'hasBooked', 'canReview'));
    }

    /**
     * Show properties by category
     */
    public function cabins()
    {
        $properties = Property::where('type', 'cabin')
                             ->with(['seller', 'reviews'])
                             ->paginate(12);
        
        return view('properties.index', [
            'properties' => $properties,
            'title' => 'Cabins & Cottages',
            'type' => 'cabin'
        ]);
    }

    public function homes()
    {
        $properties = Property::where('type', 'home')
                             ->with(['seller', 'reviews'])
                             ->paginate(12);
        
        return view('properties.index', [
            'properties' => $properties,
            'title' => 'Entire Homes',
            'type' => 'home'
        ]);
    }

    public function uniqueStays()
    {
        $properties = Property::whereIn('type', ['unique', 'treehouse', 'castle', 'boat'])
                             ->with(['seller', 'reviews'])
                             ->paginate(12);
        
        return view('properties.index', [
            'properties' => $properties,
            'title' => 'Unique Stays',
            'type' => 'unique'
        ]);
    }

    /**
     * Store a new booking
     */
    public function book(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
        ]);

        $property = Property::findOrFail($request->property_id);
        
        // Check if property is available for selected dates
        $existingBooking = Booking::where('property_id', $property->id)
                                 ->where(function($query) use ($request) {
                                     $query->whereBetween('check_in', [$request->check_in, $request->check_out])
                                           ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
                                           ->orWhere(function($q) use ($request) {
                                               $q->where('check_in', '<=', $request->check_in)
                                                 ->where('check_out', '>=', $request->check_out);
                                           });
                                 })
                                 ->where('status', '!=', 'cancelled')
                                 ->exists();

        if ($existingBooking) {
            return back()->with('error', 'Property is not available for selected dates.');
        }

        // Calculate total price
        $checkIn = new \DateTime($request->check_in);
        $checkOut = new \DateTime($request->check_out);
        $nights = $checkIn->diff($checkOut)->days;
        $totalPrice = $nights * $property->price;

        // Create booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'nights' => $nights,
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'booking_id' => $booking->id,
            'total_price' => $totalPrice,
            'message' => 'Booking created successfully'
        ]);
    }

    /**
     * Store a review for a property
     */
    public function storeReview(Request $request, $propertyId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $property = Property::findOrFail($propertyId);

        // Check if user has booked this property
        $hasBooked = Booking::where('user_id', Auth::id())
                           ->where('property_id', $property->id)
                           ->where('status', 'completed')
                           ->exists();

        if (!$hasBooked) {
            return back()->with('error', 'You can only review properties you have booked.');
        }

        // Check if user has already reviewed this property
        $existingReview = Review::where('user_id', Auth::id())
                               ->where('property_id', $property->id)
                               ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this property.');
        }

        // Create review
        Review::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your review!');
    }

    /**
     * Get property availability for calendar
     */
    public function getAvailability($propertyId, Request $request)
    {
        $property = Property::findOrFail($propertyId);

        // FullCalendar sends ISO; support both date and datetime windows
        $start = $request->get('start');
        $end = $request->get('end');
        $startAt = $start ? new \DateTime($start) : new \DateTime();
        $endAt = $end ? new \DateTime($end) : (new \DateTime())->modify('+3 months');
        $startStr = $startAt->format('Y-m-d H:i:s');
        $endStr = $endAt->format('Y-m-d H:i:s');

        // Pull bookings overlapping with the window at time precision
        $bookings = Booking::where('property_id', $property->id)
            ->where('status', '!=', 'cancelled')
            ->where(function($q) use ($startStr, $endStr) {
                $q->whereBetween('check_in_at', [$startStr, $endStr])
                  ->orWhereBetween('check_out_at', [$startStr, $endStr])
                  ->orWhere(function($qq) use ($startStr, $endStr) {
                      $qq->where('check_in_at', '<=', $startStr)
                         ->where('check_out_at', '>=', $endStr);
                  });
            })
            ->get(['check_in_at', 'check_out_at', 'check_in', 'check_out']);

        // Map to events array for FullCalendar
        $events = $bookings->map(function($b) {
            $start = $b->check_in_at ? $b->check_in_at->toIso8601String() : ($b->check_in ? $b->check_in->format('Y-m-dT00:00:00') : null);
            $end = $b->check_out_at ? $b->check_out_at->toIso8601String() : ($b->check_out ? $b->check_out->format('Y-m-dT23:59:59') : null);
            return [
                'title' => 'Booked',
                'start' => $start,
                'end' => $end,
                'allDay' => $b->check_in_at ? false : true,
            ];
        });

        return response()->json([
            'available' => true,
            'events' => $events,
            'price_per_night' => $property->price
        ]);
    }

    /**
     * Search properties with filters
     */
    public function search(Request $request)
    {
        $query = Property::with(['seller', 'reviews']);

        // Apply filters
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('check_in') && $request->filled('check_out')) {
            // Exclude properties that are booked during the requested dates
            $query->whereDoesntHave('bookings', function($q) use ($request) {
                $q->where('status', '!=', 'cancelled')
                  ->where(function($subQuery) use ($request) {
                      $subQuery->whereBetween('check_in', [$request->check_in, $request->check_out])
                               ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
                               ->orWhere(function($dateQuery) use ($request) {
                                   $dateQuery->where('check_in', '<=', $request->check_in)
                                            ->where('check_out', '>=', $request->check_out);
                               });
                  });
            });
        }

        if ($request->filled('guests')) {
            $query->where('max_guests', '>=', $request->guests);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->paginate(12);

        return view('properties.index', compact('properties'));
    }
}
