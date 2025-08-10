<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\User;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Middleware is now handled in routes/web.php

    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_properties' => Property::count(),
            'pending_properties' => Property::where('approval_status', 'pending')->count(),
            'approved_properties' => Property::where('approval_status', 'approved')->count(),
            'total_users' => User::count(),
            'verified_users' => User::where('is_verified', true)->count(),
            'unverified_users' => User::where('is_verified', false)->count(),
            'total_bookings' => Booking::count(),
            'total_revenue' => Payment::where('status', 'completed')->where('type', 'payment')->sum('amount'),
            'pending_reviews' => Review::where('is_approved', false)->count(),
        ];

        $recentProperties = Property::with('seller')
            ->where('approval_status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        $recentBookings = Booking::with(['user', 'property'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentProperties', 'recentBookings'));
    }

    /**
     * Manage properties
     */
    public function properties(Request $request)
    {
        $query = Property::with(['seller', 'reviews']);

        if ($request->has('status') && $request->status) {
            $query->where('approval_status', $request->status);
        }

        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%')
                  ->orWhereHas('seller', function($sq) use ($request) {
                      $sq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $properties = $query->latest()->paginate(20);

        return view('admin.properties.index', compact('properties'));
    }

    /**
     * View property details for approval
     */
    public function showProperty($id)
    {
        $property = Property::with(['seller', 'reviews.user'])->findOrFail($id);
        return view('admin.properties.show', compact('property'));
    }

    /**
     * Approve property
     */
    public function approveProperty($id)
    {
        $property = Property::findOrFail($id);

        $property->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'is_active' => true
        ]);

        return back()->with('success', 'Property approved successfully!');
    }

    /**
     * Reject property
     */
    public function rejectProperty(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $property = Property::findOrFail($id);

        $property->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'is_active' => false
        ]);

        return back()->with('success', 'Property rejected successfully!');
    }

    /**
     * Manage users
     */
    public function users(Request $request)
    {
        $query = User::withCount(['properties', 'bookings', 'reviews']);

        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        if ($request->has('verified') && $request->verified !== '') {
            $query->where('is_verified', $request->verified);
        }

        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Update user role
     */
    public function updateUserRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,admin,host'
        ]);

        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);

        return back()->with('success', 'User role updated successfully!');
    }

    /**
     * Approve user account
     */
    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->approve();

        return back()->with('success', 'User approved successfully!');
    }

    /**
     * Reject user account
     */
    public function rejectUser($id)
    {
        $user = User::findOrFail($id);
        $user->reject();

        return back()->with('success', 'User rejected successfully!');
    }

    /**
     * Show user details
     */
    public function showUser($id)
    {
        $user = User::with(['properties', 'bookings', 'reviews'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Manage bookings
     */
    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'property']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->whereHas('user', function($sq) use ($request) {
                    $sq->where('name', 'like', '%' . $request->search . '%');
                })->orWhereHas('property', function($sq) use ($request) {
                    $sq->where('title', 'like', '%' . $request->search . '%');
                });
            });
        }

        $bookings = $query->latest()->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Manage reviews
     */
    public function reviews(Request $request)
    {
        $query = Review::with(['user', 'property']);

        if ($request->has('status')) {
            if ($request->status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status === 'pending') {
                $query->where('is_approved', false);
            }
        }

        $reviews = $query->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Approve review
     */
    public function approveReview($id)
    {
        $review = Review::findOrFail($id);
        $review->approve(Auth::id());

        return back()->with('success', 'Review approved successfully!');
    }

    /**
     * Reject review
     */
    public function rejectReview($id)
    {
        $review = Review::findOrFail($id);
        $review->reject();

        return back()->with('success', 'Review rejected successfully!');
    }

    /**
     * Analytics and reports
     */
    public function analytics()
    {
        $monthlyStats = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->format('M Y'),
                'bookings' => Booking::whereYear('created_at', $date->year)
                                   ->whereMonth('created_at', $date->month)
                                   ->count(),
                'revenue' => Payment::whereYear('created_at', $date->year)
                                  ->whereMonth('created_at', $date->month)
                                  ->where('status', 'completed')
                                  ->where('type', 'payment')
                                  ->sum('amount'),
                'properties' => Property::whereYear('created_at', $date->year)
                                      ->whereMonth('created_at', $date->month)
                                      ->count(),
            ];
        }

        $topProperties = Property::withCount('bookings')
                               ->orderBy('bookings_count', 'desc')
                               ->limit(10)
                               ->get();

        return view('admin.analytics', compact('monthlyStats', 'topProperties'));
    }
}
