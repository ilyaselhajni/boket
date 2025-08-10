<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HostController extends Controller
{
    // Middleware is now handled in routes/web.php

    /**
     * Show the form for creating a new property
     */
    public function create()
    {
        return view('host.create-property');
    }

    /**
     * Store a newly created property
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:1',
            'bedrooms' => 'required|integer|min:1|max:20',
            'bathrooms' => 'required|integer|min:1|max:20',
            'max_guests' => 'required|integer|min:1|max:50',
            'type' => 'required|in:cabin,home,apartment,unique,treehouse,castle,boat',
            'main_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'array',
            'rules' => 'array',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'required|date_format:H:i',
            'minimum_stay' => 'required|integer|min:1|max:365',
            'maximum_stay' => 'nullable|integer|min:1|max:365',
            'cancellation_policy' => 'required|in:flexible,moderate,strict',
        ]);

        // Handle main image upload
        $mainImagePath = null;
        if ($request->hasFile('main_image')) {
            $mainImagePath = $request->file('main_image')->store('properties', 'public');
        }

        // Handle additional images upload
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('properties', 'public');
            }
        }

        // Create property
        $property = Property::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'price' => $request->price,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'max_guests' => $request->max_guests,
            'type' => $request->type,
            'main_image' => $mainImagePath ? Storage::url($mainImagePath) : null,
            'images' => array_map(function($path) {
                return Storage::url($path);
            }, $imagePaths),
            'amenities' => $request->amenities ?? [],
            'rules' => $request->rules ?? [],
            'seller_id' => Auth::id(),
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'zip_code' => $request->zip_code,
            'check_in_time' => $request->check_in_time,
            'check_out_time' => $request->check_out_time,
            'minimum_stay' => $request->minimum_stay,
            'maximum_stay' => $request->maximum_stay,
            'cancellation_policy' => $request->cancellation_policy,
            'instant_book' => $request->has('instant_book'),
            'approval_status' => 'pending',
            'is_active' => false, // Will be activated when approved
        ]);

        return redirect()->route('host.dashboard')
            ->with('success', 'Property submitted successfully! It will be reviewed by our team before going live.');
    }

    /**
     * Host dashboard
     */
    public function dashboard()
    {
        $properties = Auth::user()->properties()
            ->withCount(['bookings', 'reviews'])
            ->latest()
            ->get();

        $stats = [
            'total_properties' => $properties->count(),
            'approved_properties' => $properties->where('approval_status', 'approved')->count(),
            'pending_properties' => $properties->where('approval_status', 'pending')->count(),
            'rejected_properties' => $properties->where('approval_status', 'rejected')->count(),
            'total_bookings' => Auth::user()->properties()->withCount('bookings')->get()->sum('bookings_count'),
        ];

        return view('host.dashboard', compact('properties', 'stats'));
    }

    /**
     * Show property details for host
     */
    public function show($id)
    {
        $property = Auth::user()->properties()
            ->with(['bookings.user', 'reviews.user'])
            ->findOrFail($id);

        return view('host.property-details', compact('property'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $property = Auth::user()->properties()->findOrFail($id);

        // Only allow editing if property is not approved or is rejected
        if ($property->approval_status === 'approved') {
            return redirect()->route('host.dashboard')
                ->with('error', 'Cannot edit approved properties. Please contact support for changes.');
        }

        return view('host.edit-property', compact('property'));
    }

    /**
     * Update property
     */
    public function update(Request $request, $id)
    {
        $property = Auth::user()->properties()->findOrFail($id);

        // Only allow editing if property is not approved
        if ($property->approval_status === 'approved') {
            return redirect()->route('host.dashboard')
                ->with('error', 'Cannot edit approved properties. Please contact support for changes.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:1',
            'bedrooms' => 'required|integer|min:1|max:20',
            'bathrooms' => 'required|integer|min:1|max:20',
            'max_guests' => 'required|integer|min:1|max:50',
            'type' => 'required|in:cabin,home,apartment,unique,treehouse,castle,boat',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'array',
            'rules' => 'array',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'required|date_format:H:i',
            'minimum_stay' => 'required|integer|min:1|max:365',
            'maximum_stay' => 'nullable|integer|min:1|max:365',
            'cancellation_policy' => 'required|in:flexible,moderate,strict',
        ]);

        $updateData = $request->except(['main_image', 'images']);

        // Handle main image upload
        if ($request->hasFile('main_image')) {
            $mainImagePath = $request->file('main_image')->store('properties', 'public');
            $updateData['main_image'] = Storage::url($mainImagePath);
        }

        // Handle additional images upload
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePaths[] = Storage::url($image->store('properties', 'public'));
            }
            $updateData['images'] = array_merge($property->images ?? [], $imagePaths);
        }

        // Reset approval status to pending if property was rejected
        if ($property->approval_status === 'rejected') {
            $updateData['approval_status'] = 'pending';
            $updateData['rejection_reason'] = null;
        }

        $property->update($updateData);

        return redirect()->route('host.dashboard')
            ->with('success', 'Property updated successfully! It will be reviewed again by our team.');
    }
}
